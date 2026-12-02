<?php

namespace App\Models;

class KernelLoss extends LaboratoryAnalysis
{
    protected $fillable = [
        'tanggal',
        'shift',
        'titik_sampel',
        'losses_pct',
    ];
}
