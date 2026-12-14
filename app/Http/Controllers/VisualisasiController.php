<?php

namespace App\Http\Controllers;

use App\Services\SatuDataApi;
use Illuminate\Http\Request;

class VisualisasiController extends Controller
{
    public function index(Request $request, SatuDataApi $api)
    {
        // daftar semua dataset untuk pilihan di form (maksimal 100 per halaman di API)
        $daftar = $api->ambil('/datasets', ['per_page' => 100]);
        $dataset = $daftar['data'] ?? [];

        // dataset yang dipilih; kalau belum memilih, pakai dataset pertama
        $slug = $request->input('dataset', $dataset[0]['slug'] ?? null);

        $detail = null;
        if ($slug) {
            $hasil = $api->ambil('/datasets/' . rawurlencode($slug));
            $detail = $hasil['data'] ?? null;
        }

        $susun = $api->susunNilai($detail['values'] ?? []);

        return view('visualisasi.index', [
            'apiGagal' => $daftar === null,
            'dataset' => $dataset,
            'slug' => $slug,
            'detail' => $detail,
            'tahun' => $susun['tahun'],
            'grafik' => $susun['grafik'],
        ]);
    }
}
