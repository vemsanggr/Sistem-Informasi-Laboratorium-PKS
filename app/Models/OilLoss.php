<?php

namespace App\Models;

class OilLoss extends LaboratoryAnalysis
{
    protected $fillable = [
        'tanggal',
        'shift',
        'titik_sampel',
        'berat_labu_kosong_g',
        'berat_labu_minyak_g',
        'berat_sampel_kering_g',
        'moisture_pct',
    ];
}
