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
}
