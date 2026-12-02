<?php

namespace App\Http\Controllers;

use App\Models\OilLoss;

class OilLossController extends LaboratoryAnalysisController
{
    protected function modelClass(): string
    {
        return OilLoss::class;
    }

    protected function title(): string
    {
        return 'Oil Loss';
    }

    protected function routeName(): string
    {
        return 'oil-losses';
    }

    protected function fields(): array
    {
        return [
            'tanggal' => ['label' => 'Tanggal', 'type' => 'date', 'rules' => ['required', 'date']],
            'shift' => ['label' => 'Shift', 'type' => 'select', 'options' => ['Shift 1', 'Shift 2'], 'rules' => ['required', 'in:Shift 1,Shift 2']],
            'titik_sampel' => ['label' => 'Titik sampel', 'type' => 'select', 'options' => ['Condensate', 'EFB', 'Press Cake / Fibre', 'Nut', 'Sludge Centrifuge'], 'rules' => ['required', 'in:Condensate,EFB,Press Cake / Fibre,Nut,Sludge Centrifuge']],
            'berat_labu_kosong_g' => ['label' => 'Berat labu kosong (g)', 'type' => 'number', 'rules' => ['required', 'numeric', 'min:0']],
            'berat_labu_minyak_g' => ['label' => 'Berat labu + minyak (g)', 'type' => 'number', 'rules' => ['required', 'numeric', 'min:0']],
            'berat_sampel_kering_g' => ['label' => 'Berat sampel kering (g)', 'type' => 'number', 'rules' => ['required', 'numeric', 'gt:0']],
            'moisture_pct' => ['label' => 'Moisture (%)', 'type' => 'number', 'rules' => ['required', 'numeric', 'between:0,100']],
        ];
    }
}
