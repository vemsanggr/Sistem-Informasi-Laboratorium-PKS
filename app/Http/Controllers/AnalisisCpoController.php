<?php

namespace App\Http\Controllers;

use App\Models\AnalisisCpo;
use App\Models\LabTank;
use Illuminate\Validation\Rule;

class AnalisisCpoController extends LaboratoryAnalysisController
{
    protected function modelClass(): string
    {
        return AnalisisCpo::class;
    }

    protected function title(): string
    {
        return 'Analisis CPO';
    }

    protected function routeName(): string
    {
        return 'analisis-cpo';
    }

    protected function fields(): array
    {
        return [
            'tanggal' => ['label' => 'Tanggal sampling', 'type' => 'date', 'rules' => ['required', 'date']],
            'jam_sampling' => ['label' => 'Jam sampling', 'type' => 'time', 'rules' => ['required', 'date_format:H:i']],
            'lokasi_tangki' => ['label' => 'Lokasi tangki', 'type' => 'select', 'options' => LabTank::where('category', 'cpo')->where('is_active', true)->orderBy('name')->pluck('name')->all(), 'rules' => ['required', Rule::exists('lab_tanks', 'name')->where('category', 'cpo')->where('is_active', true)]],
            'vol_titrasi_ml' => ['label' => 'Volume titrasi (mL)', 'type' => 'number', 'rules' => ['required', 'numeric', 'min:0']],
            'normalitas' => ['label' => 'Normalitas', 'type' => 'number', 'rules' => ['required', 'numeric', 'min:0']],
            'berat_sampel_g' => ['label' => 'Berat sampel (g)', 'type' => 'number', 'rules' => ['required', 'numeric', 'gt:0']],
            'berat_cawan_basah_g' => ['label' => 'Berat cawan basah (g)', 'type' => 'number', 'rules' => ['required', 'numeric', 'min:0']],
            'berat_cawan_kering_g' => ['label' => 'Berat cawan kering (g)', 'type' => 'number', 'rules' => ['required', 'numeric', 'min:0']],
            'berat_kertas_awal_g' => ['label' => 'Berat kertas awal (g)', 'type' => 'number', 'rules' => ['required', 'numeric', 'min:0']],
            'berat_kertas_akhir_g' => ['label' => 'Berat kertas akhir (g)', 'type' => 'number', 'rules' => ['required', 'numeric', 'min:0']],
            'dobi' => ['label' => 'DOBI', 'type' => 'number', 'rules' => ['required', 'numeric', 'min:0']],
        ];
    }
}
