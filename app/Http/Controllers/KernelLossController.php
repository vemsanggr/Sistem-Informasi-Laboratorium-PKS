<?php

namespace App\Http\Controllers;

use App\Models\KernelLoss;

class KernelLossController extends LaboratoryAnalysisController
{
    protected function modelClass(): string
    {
        return KernelLoss::class;
    }

    protected function title(): string
    {
        return 'Kernel Loss';
    }

    protected function routeName(): string
    {
        return 'kernel-losses';
    }

    protected function fields(): array
    {
        return [
            'tanggal' => ['label' => 'Tanggal', 'type' => 'date', 'rules' => ['required', 'date']],
            'shift' => ['label' => 'Shift', 'type' => 'select', 'options' => ['Shift 1', 'Shift 2'], 'rules' => ['required', 'in:Shift 1,Shift 2']],
            'titik_sampel' => ['label' => 'Titik sampel', 'type' => 'select', 'options' => ['Fibre Cyclone', 'LTDS 1', 'LTDS 2', 'Claybath', 'Hydrocyclone'], 'rules' => ['required', 'in:Fibre Cyclone,LTDS 1,LTDS 2,Claybath,Hydrocyclone']],
            'losses_pct' => ['label' => 'Kernel losses (%)', 'type' => 'number', 'rules' => ['required', 'numeric', 'between:0,100']],
        ];
    }
}
