<?php

namespace App\Http\Controllers;

use App\Services\SatuDataApi;

class BerandaController extends Controller
{
    public function index(SatuDataApi $api)
    {
        $tema = $api->ambil('/themes');
        $opd = $api->ambil('/opds');
        $dataset = $api->ambil('/datasets');

        // kalau salah satu gagal diambil, tampilkan pesan di halaman
        $apiGagal = $tema === null || $opd === null || $dataset === null;

        // API belum mengirim ikon tema (nilainya null), jadi ikon dipilih di sini
        $ikonTema = [
            'kesehatan' => 'bi-heart-pulse',
            'pendidikan' => 'bi-mortarboard',
            'kependudukan' => 'bi-people',
            'infrastruktur-lingkungan' => 'bi-buildings',
            'ekonomi-umkm' => 'bi-shop',
        ];

        return view('beranda', [
            'apiGagal' => $apiGagal,
            'ikonTema' => $ikonTema,
            'tema' => $tema['data'] ?? [],
            'dataset' => array_slice($dataset['data'] ?? [], 0, 6),
            'jumlahDataset' => $dataset['meta']['total'] ?? 0,
            'jumlahOpd' => count($opd['data'] ?? []),
            'jumlahTema' => count($tema['data'] ?? []),
        ]);
    }
}
