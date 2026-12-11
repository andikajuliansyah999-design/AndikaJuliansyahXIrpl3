<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Waste extends Model
{
    protected $fillable = [
        'name',
        'price_per_kg'
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}