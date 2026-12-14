<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class SatuDataApi
{
    // Mengambil data dari REST API, hasilnya berupa array.
    // Kalau API mati atau error, hasilnya null.
    public function ambil(string $path, array $query = []): ?array
    {
        try {
            $respons = Http::acceptJson()
                ->timeout(10)
                ->get(config('satudata.api_url') . $path, $query);
        } catch (ConnectionException $e) {
            return null;
        }

        if ($respons->failed()) {
            return null;
        }

        return $respons->json();
    }

    // API mengirim satu baris untuk setiap wilayah dan tahun.
    // Di sini diubah jadi tabel (baris = wilayah, kolom = tahun) dan data untuk grafik.
    public function susunNilai(array $nilai): array
    {
        $tahun = collect($nilai)->pluck('year')->unique()->sort()->values()->all();

        $baris = [];
        foreach ($nilai as $n) {
            $baris[$n['label']][$n['year']] = $n['value'];
        }

        $grafik = [
            'labels' => array_keys($baris),
            'datasets' => [],
        ];
        foreach ($tahun as $th) {
            $data = [];
            foreach ($baris as $tahunWilayah) {
                $data[] = $tahunWilayah[$th] ?? null;
            }
            $grafik['datasets'][] = ['label' => (string) $th, 'data' => $data];
        }

        return [
            'tahun' => $tahun,
            'baris' => $baris,
            'grafik' => $grafik,
        ];
    }
}
