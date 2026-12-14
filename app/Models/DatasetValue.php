<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DatasetValue extends Model
{
    protected $fillable = ['dataset_id', 'label', 'year', 'value'];

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }
}
