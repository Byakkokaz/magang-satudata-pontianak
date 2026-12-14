<?php

namespace App\Http\Controllers;

class BerandaController extends Controller
{
    public function index()
    {
        // Data sementara (dummy) untuk membangun tampilan.
        // Nanti bagian ini diganti dengan data dari REST API: /api/v1/themes, /api/v1/opds, /api/v1/datasets
        $tema = [
            ['nama' => 'Kesehatan', 'ikon' => 'bi-heart-pulse', 'jumlah' => 1],
            ['nama' => 'Pendidikan', 'ikon' => 'bi-mortarboard', 'jumlah' => 1],
        ];

        $opd = [
            'Dinas Kesehatan',
            'Dinas Pendidikan dan Kebudayaan',
        ];

        $dataset = [
            [
                'judul' => 'Jumlah Sarana Kesehatan di Kota Pontianak',
                'opd' => 'Dinas Kesehatan',
                'tema' => 'Kesehatan',
                'tahun' => 2025,
            ],
            [
                'judul' => 'Jumlah Tenaga Pendidik di Kota Pontianak Berdasarkan Tingkat Pendidikan dan Status Pegawai',
                'opd' => 'Dinas Pendidikan dan Kebudayaan',
                'tema' => 'Pendidikan',
                'tahun' => 2025,
            ],
        ];

        return view('beranda', [
            'tema' => $tema,
            'dataset' => $dataset,
            'jumlahDataset' => count($dataset),
            'jumlahOpd' => count($opd),
            'jumlahTema' => count($tema),
        ]);
    }
}
