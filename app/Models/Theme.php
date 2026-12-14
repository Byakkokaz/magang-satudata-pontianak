<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Theme extends Model
{
    protected $fillable = ['name', 'slug', 'icon'];

    public function datasets(): HasMany
    {
        return $this->hasMany(Dataset::class);
    }
}
