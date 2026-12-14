<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Opd extends Model
{
    protected $fillable = ['name', 'slug', 'short_name'];

    public function datasets(): HasMany
    {
        return $this->hasMany(Dataset::class);
    }
}
