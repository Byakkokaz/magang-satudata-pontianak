<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\OpdResource;
use App\Models\Opd;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OpdController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $opds = Opd::withCount('datasets')->orderBy('name')->get();

        return OpdResource::collection($opds);
    }
}

