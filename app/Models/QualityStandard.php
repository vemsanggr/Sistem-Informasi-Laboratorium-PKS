<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityStandard extends Model
{
    protected $fillable = [
        'parameter',
        'maximum_value',
        'unit',
        'is_active',
    ];

    protected $casts = [
        'maximum_value' => 'decimal:4',
        'is_active' => 'boolean',
    ];
}
