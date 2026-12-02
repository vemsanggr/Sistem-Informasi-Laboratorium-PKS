<?php

namespace App\Http\Controllers;

use App\Models\LaboratoryAnalysis;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

abstract class LaboratoryAnalysisController extends Controller
{
    abstract protected function modelClass(): string;

    abstract protected function title(): string;

    abstract protected function fields(): array;

    public function index(): RedirectResponse
    {
        $this->authorize('viewAny', $this->modelClass());

        return redirect()->route('dashboard');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', $this->modelClass());

        $analysis = new ($this->modelClass())($request->validate($this->rules()));
        $analysis->created_by = $request->user()->id;
        $analysis->status = 'draft';
        $analysis->save();

        return redirect()->route('dashboard')->with('success', $this->title().' berhasil disimpan sebagai draft.');
    }

    public function edit(int $id): View
    {
        $analysis = $this->find($id);
        $this->authorize('update', $analysis);

        return view('analyses.edit', [
            'analysis' => $analysis,
            'fields' => $this->fields(),
            'title' => $this->title(),
            'updateRoute' => $this->routeName().'.update',
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $analysis = $this->find($id);
        $this->authorize('update', $analysis);
        $analysis->update($request->validate($this->rules()));

        return redirect()->route('dashboard')->with('success', $this->title().' berhasil diperbarui.');
    }

    public function approve(int $id): RedirectResponse
    {
        $analysis = $this->find($id);
        $this->authorize('approve', $analysis);

        $analysis->status = 'approved';
        $analysis->approved_by = request()->user()->id;
        $analysis->save();

        return redirect()->route('dashboard')->with('success', $this->title().' telah diverifikasi dan dikunci.');
    }

    protected function rules(): array
    {
        return collect($this->fields())
            ->mapWithKeys(fn (array $field, string $name) => [$name => $field['rules']])
            ->all();
    }

    protected function find(int $id): LaboratoryAnalysis
    {
        $model = $this->modelClass();

        return $model::query()->findOrFail($id);
    }

    abstract protected function routeName(): string;
}
