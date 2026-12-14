<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ThemeResource;
use App\Models\Theme;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ThemeController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $themes = Theme::withCount('datasets')->orderBy('name')->get();

        return ThemeResource::collection($themes);
    }
}

