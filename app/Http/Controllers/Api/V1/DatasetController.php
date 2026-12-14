<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\DatasetResource;
use App\Models\Dataset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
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
}

