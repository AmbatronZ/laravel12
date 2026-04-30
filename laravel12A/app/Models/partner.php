<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $fillable = [
        'name',
        'logo',
        'website',
        'is_active',
        'order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Scope hanya yang aktif, urut by order
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }
}