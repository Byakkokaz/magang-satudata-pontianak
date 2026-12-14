<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dataset extends Model
{
    protected $fillable = [
        'theme_id',
        'opd_id',
        'title',
        'slug',
        'description',
        'unit',
        'data_custodian',
        'update_frequency',
        'coverage',
        'release_year',
    ];

    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }

    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class);
    }

    public function values(): HasMany
    {
        return $this->hasMany(DatasetValue::class);
    }
}
