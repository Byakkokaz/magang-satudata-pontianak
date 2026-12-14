<?php

namespace Database\Seeders;

use App\Models\Dataset;
use App\Models\DatasetValue;
use App\Models\Opd;
use App\Models\Theme;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class CsvDatasetSeeder extends Seeder
{
    public function run(): void
    {
        $datasetsPath = database_path('seeders/data/datasets.csv');
        $valuesPath = database_path('seeders/data/dataset_values.csv');

        $datasetsByTitle = [];

        foreach ($this->readCsv($datasetsPath) as $row) {
            $themeName = $this->cleanText($row['theme'] ?? '');
            $opdName = $this->cleanText($row['opd'] ?? '');
            $opdShort = $this->cleanText($row['opd_short'] ?? '');
            $title = $this->cleanText($row['title'] ?? '');

            if ($themeName === '' || $opdName === '' || $title === '') {
                continue;
            }

            $theme = Theme::firstOrCreate(
                ['slug' => Str::slug($themeName)],
                ['name' => $themeName]
            );

            $opd = Opd::firstOrCreate(
                ['slug' => Str::slug($opdName)],
                [
                    'name' => $opdName,
                    'short_name' => $opdShort !== '' ? $opdShort : null,
                ]
            );

            $description = $this->cleanText($row['description'] ?? '');

            $dataset = Dataset::updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'theme_id' => $theme->id,
                    'opd_id' => $opd->id,
                    'title' => $title,
                    'description' => $description !== '' ? $description : null,
                    'unit' => $this->cleanText($row['unit'] ?? ''),
                    'update_frequency' => $this->cleanText($row['update_frequency'] ?? 'Tahunan') ?: 'Tahunan',
                    'coverage' => $this->cleanText($row['coverage'] ?? 'Kota Pontianak') ?: 'Kota Pontianak',
                    'release_year' => (int) $this->cleanText($row['release_year'] ?? date('Y')),
                ]
            );

            $datasetsByTitle[$title] = $dataset;
        }

        foreach ($this->readCsv($valuesPath) as $row) {
            $datasetTitle = $this->cleanText($row['dataset_title'] ?? '');
            $label = $this->cleanText($row['label'] ?? '');
            $year = (int) $this->cleanText($row['year'] ?? '');
            $value = $this->parseNumericValue($row['value'] ?? '');

            if ($datasetTitle === '' || $label === '' || $year === 0 || $value === null) {
                continue;
            }

            $dataset = $datasetsByTitle[$datasetTitle]
                ?? Dataset::where('slug', Str::slug($datasetTitle))->first();

            if (! $dataset) {
                continue;
            }

            DatasetValue::updateOrCreate(
                [
                    'dataset_id' => $dataset->id,
                    'label' => $label,
                    'year' => $year,
                ],
                [
                    'value' => $value,
                ]
            );
        }
    }

    private function readCsv(string $path): array
    {
        if (! is_file($path)) {
            throw new RuntimeException("CSV file not found: {$path}");
        }

        $handle = fopen($path, 'r');
        if ($handle === false) {
            throw new RuntimeException("Unable to open CSV file: {$path}");
        }

        $headers = fgetcsv($handle);
        if ($headers === false) {
            fclose($handle);
            return [];
        }

        $headers = array_map(function ($header, $index) {
            $header = $this->cleanText((string) $header);
            if ($index === 0) {
                $header = preg_replace('/^\xEF\xBB\xBF/', '', $header);
            }
            return $header;
        }, $headers, array_keys($headers));

        $rows = [];
        while (($data = fgetcsv($handle)) !== false) {
            if ($data === [null] || count($data) !== count($headers)) {
                continue;
            }

            $cleaned = array_map(fn ($item) => $this->cleanText((string) $item), $data);
            $rows[] = array_combine($headers, $cleaned);
        }

        fclose($handle);

        return $rows;
    }

    private function cleanText(string $value): string
    {
        return trim((string) preg_replace('/\s+/', ' ', $value));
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

