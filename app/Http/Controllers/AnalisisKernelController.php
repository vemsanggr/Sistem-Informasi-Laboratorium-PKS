<?php

namespace App\Http\Controllers;

use App\Models\AnalisisKernel;
use App\Models\LabTank;
use Illuminate\Validation\Rule;

class AnalisisKernelController extends LaboratoryAnalysisController
{
    protected function modelClass(): string
    {
        return AnalisisKernel::class;
    }

    protected function title(): string
    {
        return 'Analisis Kernel';
    }

    protected function routeName(): string
    {
        return 'analisis-kernel';
    }

    protected function fields(): array
    {
        return [
            'tanggal' => ['label' => 'Tanggal sampling', 'type' => 'date', 'rules' => ['required', 'date']],
            'jam_sampling' => ['label' => 'Jam sampling', 'type' => 'time', 'rules' => ['required', 'date_format:H:i']],
            'lokasi_silo' => ['label' => 'Lokasi silo', 'type' => 'select', 'options' => LabTank::where('category', 'kernel')->where('is_active', true)->orderBy('name')->pluck('name')->all(), 'rules' => ['required', Rule::exists('lab_tanks', 'name')->where('category', 'kernel')->where('is_active', true)]],
            'moisture_pct' => ['label' => 'Moisture (%)', 'type' => 'number', 'rules' => ['required', 'numeric', 'between:0,100']],
            'dirt_pct' => ['label' => 'Dirt (%)', 'type' => 'number', 'rules' => ['required', 'numeric', 'between:0,100']],
            'broken_kernel_pct' => ['label' => 'Broken kernel (%)', 'type' => 'number', 'rules' => ['required', 'numeric', 'between:0,100']],
        ];
    }
}
