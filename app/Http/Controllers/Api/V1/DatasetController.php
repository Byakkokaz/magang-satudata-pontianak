<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDatasetRequest;
use App\Http\Resources\DatasetResource;
use App\Models\Dataset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DatasetController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = max(1, min(100, $request->integer('per_page', 10)));

        $datasets = Dataset::with(['theme', 'opd'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim((string) $request->input('search'));
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('theme'), function ($query) use ($request) {
                $themeSlug = trim((string) $request->input('theme'));
                $query->whereHas('theme', fn ($q) => $q->where('slug', $themeSlug));
            })
            ->when($request->filled('opd'), function ($query) use ($request) {
                $opdSlug = trim((string) $request->input('opd'));
                $query->whereHas('opd', fn ($q) => $q->where('slug', $opdSlug));
            })
            ->when($request->filled('year'), function ($query) use ($request) {
                $query->where('release_year', $request->integer('year'));
            })
            ->latest()
            ->paginate($perPage);

        return DatasetResource::collection($datasets);
    }

    public function show(string $slug): DatasetResource|JsonResponse
    {
        $dataset = Dataset::with([
            'theme',
            'opd',
            'values' => fn ($query) => $query->orderBy('year')->orderBy('label'),
        ])->where('slug', $slug)->first();

        if (! $dataset) {
            return response()->json([
                'message' => 'Dataset tidak ditemukan.',
            ], 404);
        }

        return new DatasetResource($dataset);
    }

    public function exportCsv(string $slug): StreamedResponse|JsonResponse
    {
        $dataset = Dataset::with([
            'values' => fn ($query) => $query->orderBy('year')->orderBy('label'),
        ])->where('slug', $slug)->first();

        if (! $dataset) {
            return response()->json([
                'message' => 'Dataset tidak ditemukan.',
            ], 404);
        }

        return response()->streamDownload(function () use ($dataset) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['label', 'tahun', 'nilai', 'satuan']);

            foreach ($dataset->values as $item) {
                fputcsv($handle, [
                    $item->label,
                    $item->year,
                    (float) $item->value,
                    $dataset->unit,
                ]);
            }

            fclose($handle);
        }, "{$dataset->slug}.csv", [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function store(StoreDatasetRequest $request): JsonResponse
    {
        $dataset = DB::transaction(function () use ($request) {
            $values = $request->hasFile('file')
                ? $this->parseCsvValues($request->file('file')->getRealPath())
                : collect($request->input('values', []))->map(fn (array $item) => [
                    'label' => trim((string) $item['label']),
                    'year' => (int) $item['year'],
                    'value' => (float) $item['value'],
                ])->all();

            $dataset = Dataset::create([
                'theme_id' => $request->integer('theme_id'),
                'opd_id' => $request->integer('opd_id'),
                'title' => trim((string) $request->input('title')),
                'slug' => $this->generateUniqueSlug((string) $request->input('title')),
                'description' => $request->filled('description') ? trim((string) $request->input('description')) : null,
                'unit' => trim((string) $request->input('unit')),
                'data_custodian' => $request->filled('data_custodian')
                    ? trim((string) $request->input('data_custodian'))
                    : 'Diskominfo Kota Pontianak',
                'update_frequency' => $request->filled('update_frequency')
                    ? trim((string) $request->input('update_frequency'))
                    : 'Tahunan',
                'coverage' => $request->filled('coverage')
                    ? trim((string) $request->input('coverage'))
                    : 'Kota Pontianak',
                'release_year' => $request->integer('release_year'),
            ]);

            $dataset->values()->createMany($values);

            return $dataset;
        });

        return (new DatasetResource($dataset->load(['theme', 'opd', 'values'])))
            ->response()
            ->setStatusCode(201);
    }

    public function downloadTemplate(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['label', 'tahun', 'nilai']);
            fputcsv($handle, ['Pontianak Kota', 2025, 1250]);
            fputcsv($handle, ['Pontianak Barat', 2025, 1480]);
            fclose($handle);
        }, 'template-dataset.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function generateUniqueSlug(string $title): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;

        while (Dataset::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-" . random_int(1000, 9999);
        }

        return $slug;
    }

    private function parseCsvValues(string $path): array
    {
        $handle = fopen($path, 'r');
        if ($handle === false) {
            throw ValidationException::withMessages([
                'file' => ['File CSV tidak dapat dibuka.'],
            ]);
        }

        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);
            throw ValidationException::withMessages([
                'file' => ['File CSV kosong atau format tidak valid.'],
            ]);
        }

        $values = [];
        $lineNumber = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $lineNumber++;

            if ($row === [null] || count(array_filter($row, fn ($cell) => trim((string) $cell) !== '')) === 0) {
                continue;
            }

            if (count($row) < 3) {
                fclose($handle);
                throw ValidationException::withMessages([
                    'file' => ["Baris {$lineNumber} pada file CSV harus memiliki minimal 3 kolom (label, year, value)."],
                ]);
            }

            $label = trim((string) preg_replace('/\s+/', ' ', (string) $row[0]));
            $yearRaw = trim((string) $row[1]);
            $numericValue = $this->parseNumericValue((string) $row[2]);

            if ($label === '' || ! preg_match('/^\d{4}$/', $yearRaw) || $numericValue === null) {
                fclose($handle);
                throw ValidationException::withMessages([
                    'file' => ["Format data pada baris {$lineNumber} file CSV tidak valid."],
                ]);
            }

            $values[] = [
                'label' => $label,
                'year' => (int) $yearRaw,
                'value' => $numericValue,
            ];
        }

        fclose($handle);

        if ($values === []) {
            throw ValidationException::withMessages([
                'file' => ['File CSV tidak berisi baris data yang valid.'],
            ]);
        }

        return $values;
    }

    private function parseNumericValue(string $raw): ?float
    {
        $cleaned = preg_replace('/\s+/', '', trim($raw));
        if ($cleaned === '' || $cleaned === null) {
            return null;
        }

        $hasComma = str_contains($cleaned, ',');
        $hasDot = str_contains($cleaned, '.');

        if ($hasComma && $hasDot) {
            if (strrpos($cleaned, ',') > strrpos($cleaned, '.')) {
                $cleaned = str_replace('.', '', $cleaned);
                $cleaned = str_replace(',', '.', $cleaned);
            } else {
                $cleaned = str_replace(',', '', $cleaned);
            }
        } elseif ($hasComma) {
            if (preg_match('/^-?\d{1,3}(,\d{3})+$/', $cleaned)) {
                $cleaned = str_replace(',', '', $cleaned);
            } else {
                $cleaned = str_replace(',', '.', $cleaned);
            }
        } elseif ($hasDot && preg_match('/^-?\d{1,3}(\.\d{3})+$/', $cleaned)) {
            $cleaned = str_replace('.', '', $cleaned);
        }

        return is_numeric($cleaned) ? (float) $cleaned : null;
    }
}

