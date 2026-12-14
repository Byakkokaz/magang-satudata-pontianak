<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DatasetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'unit' => $this->unit,
            'data_custodian' => $this->data_custodian,
            'update_frequency' => $this->update_frequency,
            'coverage' => $this->coverage,
            'release_year' => $this->release_year,
            'theme' => new ThemeResource($this->whenLoaded('theme')),
            'opd' => new OpdResource($this->whenLoaded('opd')),
            'values' => DatasetValueResource::collection($this->whenLoaded('values')),
        ];
    }
}

