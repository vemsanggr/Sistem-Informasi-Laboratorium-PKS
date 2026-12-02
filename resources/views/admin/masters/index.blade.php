<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Master Laboratorium | SIMLAB PKS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
    <main class="mx-auto max-w-7xl space-y-6 px-4 py-8 md:px-8">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-forest-700 hover:underline">&larr; Dashboard</a>
                <h1 class="mt-2 font-display text-2xl font-extrabold">Master Laboratorium</h1>
                <p class="mt-1 text-sm text-slate-500">Pengelolaan lokasi sampling dan batas standar mutu · Asisten QC</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold">Keluar</button></form>
        </header>
        @if (session('success'))<div role="status" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>@endif
        @if ($errors->any())<div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <section class="grid gap-6 xl:grid-cols-2">
            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-panel">
                <h2 class="font-display text-lg font-bold">Lokasi Sampling</h2>
                <form method="POST" action="{{ route('master.tanks.store') }}" class="mt-4 grid gap-3 sm:grid-cols-[1fr_2fr_auto]">
                    @csrf
                    <select class="field" name="category" required><option value="cpo">CPO</option><option value="kernel">Kernel</option></select>
                    <input class="field" name="name" placeholder="Nama lokasi / tangki" maxlength="100" required>
                    <button class="rounded-lg bg-forest-700 px-4 py-2 text-sm font-bold text-white">Tambah</button>
                </form>
                <div class="mt-4 divide-y divide-slate-100">
                    @forelse ($tanks as $tank)
                        <form method="POST" action="{{ route('master.tanks.update', $tank) }}" class="grid gap-2 py-3 sm:grid-cols-[1fr_2fr_1fr_auto]">
                            @csrf
                            @method('PATCH')
                            <select class="field" name="category"><option value="cpo" @selected($tank->category === 'cpo')>CPO</option><option value="kernel" @selected($tank->category === 'kernel')>Kernel</option></select>
                            <input class="field" name="name" value="{{ $tank->name }}" required maxlength="100">
                            <select class="field" name="is_active"><option value="1" @selected($tank->is_active)>Aktif</option><option value="0" @selected(! $tank->is_active)>Nonaktif</option></select>
                            <button class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold">Simpan</button>
                        </form>
                    @empty
                        <p class="py-5 text-sm text-slate-400">Belum ada lokasi sampling.</p>
                    @endforelse
                </div>
            </article>

            <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-panel">
                <h2 class="font-display text-lg font-bold">Batas Standar Mutu</h2>
                <form method="POST" action="{{ route('master.standards.store') }}" class="mt-4 grid gap-3 sm:grid-cols-2">
                    @csrf
                    <input class="field" name="parameter" placeholder="Parameter (contoh: FFA)" required maxlength="100">
                    <input class="field" type="number" step="any" min="0" name="maximum_value" placeholder="Batas maksimum" required>
                    <input class="field" name="unit" placeholder="Satuan (contoh: %)" required maxlength="20">
                    <button class="rounded-lg bg-forest-700 px-4 py-2 text-sm font-bold text-white">Tambah Standar</button>
                </form>
                <div class="mt-4 space-y-3">
                    @forelse ($standards as $standard)
                        <form method="POST" action="{{ route('master.standards.update', $standard) }}" class="grid gap-2 rounded-lg bg-slate-50 p-3 sm:grid-cols-2">
                            @csrf
                            @method('PATCH')
                            <input class="field" name="parameter" value="{{ $standard->parameter }}" required maxlength="100">
                            <input class="field" type="number" step="any" min="0" name="maximum_value" value="{{ $standard->maximum_value }}" required>
                            <input class="field" name="unit" value="{{ $standard->unit }}" required maxlength="20">
                            <select class="field" name="is_active"><option value="1" @selected($standard->is_active)>Aktif</option><option value="0" @selected(! $standard->is_active)>Nonaktif</option></select>
                            <button class="sm:col-span-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold">Simpan Standar</button>
                        </form>
                    @empty
                        <p class="py-5 text-sm text-slate-400">Belum ada standar mutu.</p>
                    @endforelse
                </div>
            </article>
        </section>
    </main>
</body>
</html>
