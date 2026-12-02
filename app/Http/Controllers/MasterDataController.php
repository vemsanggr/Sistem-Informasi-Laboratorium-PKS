<?php

namespace App\Http\Controllers;

use App\Models\LabTank;
use App\Models\QualityStandard;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MasterDataController extends Controller
{
    public function index(): View
    {
        return view('admin.masters.index', [
            'tanks' => LabTank::query()->orderBy('category')->orderBy('name')->get(),
            'standards' => QualityStandard::query()->orderBy('parameter')->get(),
        ]);
    }

    public function storeTank(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', Rule::in(['cpo', 'kernel'])],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('lab_tanks', 'name')->where('category', $request->input('category')),
            ],
        ]);

        LabTank::create($validated + ['is_active' => true]);

        return back()->with('success', 'Lokasi sampling berhasil ditambahkan.');
    }

    public function updateTank(Request $request, LabTank $tank): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', Rule::in(['cpo', 'kernel'])],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('lab_tanks', 'name')
                    ->where('category', $request->input('category'))
                    ->ignore($tank->id),
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        $tank->update($validated);

        return back()->with('success', 'Lokasi sampling berhasil diperbarui.');
    }

    public function storeStandard(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'parameter' => ['required', 'string', 'max:100', 'unique:quality_standards,parameter'],
            'maximum_value' => ['required', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:20'],
        ]);

        QualityStandard::create($validated + ['is_active' => true]);

        return back()->with('success', 'Batas standar mutu berhasil ditambahkan.');
    }

    public function updateStandard(Request $request, QualityStandard $standard): RedirectResponse
    {
        $validated = $request->validate([
            'parameter' => ['required', 'string', 'max:100', Rule::unique('quality_standards', 'parameter')->ignore($standard->id)],
            'maximum_value' => ['required', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:20'],
            'is_active' => ['required', 'boolean'],
        ]);

        $standard->update($validated);

        return back()->with('success', 'Batas standar mutu berhasil diperbarui.');
    }
}
