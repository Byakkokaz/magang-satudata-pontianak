<?php

namespace App\Http\Controllers;

use App\Services\SatuDataApi;

class OpdController extends Controller
{
    public function index(SatuDataApi $api)
    {
        $opd = $api->ambil('/opds');

        return view('opd.index', [
            'apiGagal' => $opd === null,
            'opd' => $opd['data'] ?? [],
        ]);
    }
}
