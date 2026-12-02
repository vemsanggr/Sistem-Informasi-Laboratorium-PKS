<?php

namespace App\Models;

class AnalisisCpo extends LaboratoryAnalysis
{
    protected $fillable = [
        'tanggal',
        'jam_sampling',
        'lokasi_tangki',
        'vol_titrasi_ml',
        'normalitas',
        'berat_sampel_g',
        'berat_cawan_basah_g',
        'berat_cawan_kering_g',
        'berat_kertas_awal_g',
        'berat_kertas_akhir_g',
        'dobi',
    ];
}
