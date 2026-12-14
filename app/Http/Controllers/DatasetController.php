<?php

namespace App\Http\Controllers;

use App\Services\SatuDataApi;
use Illuminate\Http\Request;

class DatasetController extends Controller
{
    public function index(Request $request, SatuDataApi $api)
    {
        // filter dari form, nama parameternya sama dengan yang dipakai API
        $filter = array_filter($request->only(['search', 'theme', 'opd']), 'filled');

        $parameterApi = $filter;
        if ($request->filled('page')) {
            $parameterApi['page'] = $request->input('page');
        }

        $dataset = $api->ambil('/datasets', $parameterApi);
        $tema = $api->ambil('/themes');
        $opd = $api->ambil('/opds');

        $apiGagal = $dataset === null || $tema === null || $opd === null;

        return view('dataset.index', [
            'apiGagal' => $apiGagal,
            'filter' => $filter,
            'dataset' => $dataset['data'] ?? [],
            'meta' => $dataset['meta'] ?? null,
            'tema' => $tema['data'] ?? [],
            'opd' => $opd['data'] ?? [],
        ]);
    }

    public function show(string $slug, SatuDataApi $api)
    {
        $hasil = $api->ambil('/datasets/' . rawurlencode($slug));

        if ($hasil === null || empty($hasil['data'])) {
            return response()->view('dataset.show', ['dataset' => null], 404);
        }

        $dataset = $hasil['data'];
        $susun = $api->susunNilai($dataset['values'] ?? []);

        return view('dataset.show', [
            'dataset' => $dataset,
            'tahun' => $susun['tahun'],
            'baris' => $susun['baris'],
            'grafik' => $susun['grafik'],
            'urlCsv' => config('satudata.api_url') . '/datasets/' . rawurlencode($slug) . '/export/csv',
        ]);
    }
}
