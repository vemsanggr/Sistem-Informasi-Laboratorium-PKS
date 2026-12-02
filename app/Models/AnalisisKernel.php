<?php

namespace App\Models;

class AnalisisKernel extends LaboratoryAnalysis
{
    protected $fillable = [
        'tanggal',
        'jam_sampling',
        'lokasi_silo',
        'moisture_pct',
        'dirt_pct',
        'broken_kernel_pct',
    ];
}
