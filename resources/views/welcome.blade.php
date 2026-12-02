<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIMLAB PKS | Laboratorium</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ activeNav: 'overview', mobileMenu: false }" class="min-h-screen">
    @php
        $kpis = $kpis ?? [];
        $trendLabels = $trendLabels ?? [];
        $trendFfa = $trendFfa ?? [];
        $trendMoisture = $trendMoisture ?? [];
        $recentAnalyses = $recentAnalyses ?? [];
        $cpoTanks = $cpoTanks ?? ['Vacuum Dryer', 'Storage Tank 01', 'Storage Tank 02', 'Dispatch'];
        $kernelSilos = $kernelSilos ?? ['Kernel Silo 01', 'Kernel Silo 02', 'Bulking'];
        $qualityStandards = $qualityStandards ?? [];
        $ffaWarning = (float) ($qualityStandards['FFA Waspada'] ?? 3.5);
        $ffaCritical = (float) ($qualityStandards['FFA'] ?? 4.5);
        $cpoMoistureLimit = (float) ($qualityStandards['Moisture CPO'] ?? 0.15);
        $cpoDirtLimit = (float) ($qualityStandards['Dirt CPO'] ?? 0.015);
        $odmLimit = (float) ($qualityStandards['ODM Press Fibre'] ?? 4.5);
        $owmLimit = (float) ($qualityStandards['OWM Sludge'] ?? 0.8);
    @endphp
    <div class="min-h-screen lg:flex">
        <aside class="hidden w-[246px] shrink-0 border-r border-[#e7ece8] bg-white lg:flex lg:flex-col">
            <a href="{{ url('/') }}" class="flex h-[76px] items-center gap-3 border-b border-[#edf1ee] px-6">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-forest-700 text-white">
                    <svg viewBox="0 0 24 24" fill="none" class="h-6 w-6" aria-hidden="true"><path d="M12 3.5c-2.7 3.4-6.5 7.5-6.5 11.1a6.5 6.5 0 0 0 13 0C18.5 11 14.7 6.9 12 3.5Z" stroke="currentColor" stroke-width="1.7"/><path d="M9 15.2c.2 1.5 1.2 2.4 2.7 2.7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                </span>
                <span>
                    <span class="block font-display text-[15px] font-extrabold tracking-tight text-ink">SIMLAB <span class="text-forest-600">PKS</span></span>
                    <span class="mt-0.5 block text-[10px] font-semibold uppercase tracking-[.15em] text-slate-400">Laboratory information</span>
                </span>
            </a>
            <div class="px-4 pt-7">
                <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[.16em] text-slate-400">Menu utama</p>
                <nav class="space-y-1">
                    <a href="#overview" @click="activeNav = 'overview'" :class="{ 'active': activeNav === 'overview' }" class="nav-link flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-600">
                        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/></svg>
                        Ringkasan
                    </a>
                    @if (auth()->user()->hasRole(\App\Models\User::ROLE_ADMIN_IT))
                        <a href="{{ route('users.index') }}" class="nav-link flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-600">
                            <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20m6-9a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm7-5h4m-2-2v4m-4 9.5V20m-3-4.5a3.5 3.5 0 0 1 3.5 3.5V20" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Manajemen Akun
                        </a>
                    @endif
                    @if (in_array(auth()->user()->role, [\App\Models\User::ROLE_ANALIS_LAB], true))
                        <a href="#cpo" @click="activeNav = 'cpo'" :class="{ 'active': activeNav === 'cpo' }" class="nav-link flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-600">
                            <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3.5c-2.7 3.4-6.5 7.5-6.5 11.1a6.5 6.5 0 0 0 13 0C18.5 11 14.7 6.9 12 3.5Z" stroke="currentColor" stroke-width="1.7"/><path d="M9 15.2c.2 1.5 1.2 2.4 2.7 2.7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            Analisis CPO
                        </a>
                        <a href="#kernel" @click="activeNav = 'kernel'" :class="{ 'active': activeNav === 'kernel' }" class="nav-link flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-600">
                            <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3.5 19 7v5.5c0 4.1-2.8 6.8-7 8-4.2-1.2-7-3.9-7-8V7l7-3.5Z" stroke="currentColor" stroke-width="1.7"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Analisis Kernel
                        </a>
                        <a href="#losses" @click="activeNav = 'losses'" :class="{ 'active': activeNav === 'losses' }" class="nav-link flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-600">
                            <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 19.5h16M6.5 16V10m5 6V5m5 11v-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="m5 7 5-3 5 4 4-3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Oil &amp; Kernel Losses
                        </a>
                    @endif
                </nav>
                <p class="mb-3 mt-8 px-3 text-[10px] font-bold uppercase tracking-[.16em] text-slate-400">Data laboratorium</p>
                <a href="#history" @click="activeNav = 'history'" :class="{ 'active': activeNav === 'history' }" class="nav-link flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-600">
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 4.5h14v16H5zM8 8h8M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Riwayat analisis
                </a>
                @if (auth()->user()->hasRole(\App\Models\User::ROLE_ASISTEN_LAB))
                    <a href="{{ route('master.index') }}" class="nav-link flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-600">
                        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 20h16M6 20V8l6-4 6 4v12M9 11h.01M15 11h.01M9 15h.01M15 15h.01" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Kelola Master Data
                    </a>
                @endif
            </div>
            <div class="mt-auto border-t border-[#edf1ee] p-5">
                <div class="rounded-xl bg-[#f7f9f7] p-3.5">
                    <div class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Sistem laboratorium
                    </div>
                    <p class="mt-1.5 pl-4 text-[11px] text-slate-400">Siap menerima data analisis</p>
                </div>
            </div>
        </aside>

        <main class="min-w-0 flex-1">
            <header class="sticky top-0 z-30 flex h-[68px] items-center justify-between border-b border-[#e7ece8] bg-white/95 px-4 backdrop-blur md:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" @click="mobileMenu = !mobileMenu" aria-label="Buka menu">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </button>
                    <div>
                        <p class="text-[11px] font-medium text-slate-400">Pabrik Kelapa Sawit <span class="mx-1.5">/</span> <span class="text-slate-600">Laboratorium</span></p>
                        <h1 class="mt-0.5 font-display text-sm font-bold text-ink md:text-base">Dashboard Laboratorium</h1>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    @if (auth()->user()->hasRole(\App\Models\User::ROLE_ASISTEN_LAB, \App\Models\User::ROLE_VIEWER))
                        <a href="{{ route('reports.daily.csv', ['tanggal' => now()->toDateString()]) }}" class="hidden rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50 sm:inline-flex">Unduh Laporan CSV</a>
                        <a href="{{ route('reports.daily.print', ['tanggal' => now()->toDateString()]) }}" target="_blank" rel="noopener" class="hidden rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50 xl:inline-flex">Cetak / PDF</a>
                    @endif
                    <div class="hidden text-right sm:block">
                        <p class="text-xs font-semibold text-slate-700">{{ auth()->user()->name ?? 'Analis Laboratorium' }}</p>
                        <p class="mt-0.5 text-[10px] text-slate-400">{{ auth()->user()->hasRole(\App\Models\User::ROLE_ADMIN_IT) ? 'Admin IT · akses baca saja' : 'Petugas lab' }}</p>
                    </div>
                    <div class="grid h-9 w-9 place-items-center rounded-full bg-forest-100 text-xs font-bold text-forest-700">
                        {{ strtoupper(substr(auth()->user()->name ?? 'AL', 0, 2)) }}
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                        @csrf
                        <button class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50" type="submit">Keluar</button>
                    </form>
                </div>
            </header>

            <div x-cloak x-show="mobileMenu" @click.outside="mobileMenu = false" class="fixed inset-x-0 top-[68px] z-20 border-b border-slate-200 bg-white p-3 shadow-lg lg:hidden">
                <nav class="grid grid-cols-2 gap-1">
                    <a @click="activeNav='overview'; mobileMenu=false" href="#overview" class="rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-forest-50">Ringkasan</a>
                    @if (auth()->user()->hasRole(\App\Models\User::ROLE_ADMIN_IT))
                        <a @click="mobileMenu=false" href="{{ route('users.index') }}" class="rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-forest-50">Manajemen Akun</a>
                    @endif
                    @if (in_array(auth()->user()->role, [\App\Models\User::ROLE_ANALIS_LAB], true))
                        <a @click="activeNav='cpo'; mobileMenu=false" href="#cpo" class="rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-forest-50">Analisis CPO</a>
                        <a @click="activeNav='kernel'; mobileMenu=false" href="#kernel" class="rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-forest-50">Analisis Kernel</a>
                        <a @click="activeNav='losses'; mobileMenu=false" href="#losses" class="rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-forest-50">Oil &amp; Kernel Losses</a>
                    @endif
                    <a @click="activeNav='history'; mobileMenu=false" href="#history" class="rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-forest-50">Riwayat</a>
                    @if (auth()->user()->hasRole(\App\Models\User::ROLE_ASISTEN_LAB))
                        <a @click="mobileMenu=false" href="{{ route('master.index') }}" class="rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-forest-50">Kelola Master Data</a>
                    @endif
                    @if (auth()->user()->hasRole(\App\Models\User::ROLE_ASISTEN_LAB, \App\Models\User::ROLE_VIEWER))
                        <a @click="mobileMenu=false" href="{{ route('reports.daily.csv', ['tanggal' => now()->toDateString()]) }}" class="rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-forest-50">Unduh Laporan CSV</a>
                        <a @click="mobileMenu=false" href="{{ route('reports.daily.print', ['tanggal' => now()->toDateString()]) }}" class="rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-forest-50">Cetak / PDF</a>
                    @endif
                </nav>
            </div>

            <div class="mx-auto max-w-[1500px] space-y-7 px-4 py-6 md:px-8 md:py-8">
                @if (session('success'))
                    <div role="status" class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <p class="font-bold">Data belum dapat disimpan. Periksa kembali:</p>
                        <ul class="mt-1 list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <section id="overview" class="section-anchor">
                    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[.12em] text-forest-600">Pemantauan proses</p>
                            <h2 class="mt-1 font-display text-xl font-extrabold tracking-tight text-ink md:text-2xl">Ringkasan Hari Ini</h2>
                            <p class="mt-1 text-sm text-slate-500">Pantau hasil pengujian mutu dan kehilangan produksi.</p>
                        </div>
                        <span class="rounded-lg border border-[#e3eae5] bg-white px-3 py-2 text-xs font-semibold text-slate-600">
                            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                        </span>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        <div class="rounded-xl border border-[#e8eee9] bg-white p-5 shadow-panel">
                            <div class="flex items-start justify-between">
                                <div><p class="text-xs font-semibold text-slate-500">Total analisis hari ini</p><p class="mt-3 font-display text-3xl font-extrabold text-ink">{{ number_format($kpis['total_today'] ?? 0) }}</p></div>
                                <span class="grid h-10 w-10 place-items-center rounded-xl bg-blue-50 text-blue-600"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><path d="M5 4.5h14v16H5zM8 8h8M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                            </div>
                            <p class="mt-2 text-[11px] text-slate-400">Seluruh jenis pengujian</p>
                        </div>
                        <div class="rounded-xl border border-[#e8eee9] bg-white p-5 shadow-panel">
                            <div class="flex items-start justify-between">
                                <div><p class="text-xs font-semibold text-slate-500">Data disetujui hari ini</p><p class="mt-3 font-display text-3xl font-extrabold text-forest-700">{{ number_format($kpis['normal'] ?? 0) }}</p></div>
                                <span class="grid h-10 w-10 place-items-center rounded-xl bg-forest-50 text-forest-600"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><path d="m5 12 4.5 4.5L19 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/></svg></span>
                            </div>
                            <p class="mt-2 text-[11px] text-slate-400">Status approved</p>
                        </div>
                        <div class="rounded-xl border border-[#e8eee9] bg-white p-5 shadow-panel">
                            <div class="flex items-start justify-between">
                                <div><p class="text-xs font-semibold text-slate-500">Perlu tindak lanjut</p><p class="mt-3 font-display text-3xl font-extrabold text-rose-600">{{ number_format($kpis['out_of_spec'] ?? 0) }}</p></div>
                                <span class="grid h-10 w-10 place-items-center rounded-xl bg-rose-50 text-rose-600"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><path d="M12 8v4m0 4h.01M10.3 4.8 3.9 16a2 2 0 0 0 1.7 3h12.8a2 2 0 0 0 1.7-3L13.7 4.8a2 2 0 0 0-3.4 0Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                            </div>
                            <p class="mt-2 text-[11px] text-slate-400">Hasil di luar spesifikasi</p>
                        </div>
                        <div class="rounded-xl border border-[#e8eee9] bg-white p-5 shadow-panel">
                            <div class="flex items-start justify-between">
                                <div><p class="text-xs font-semibold text-slate-500">Pemeriksaan tercatat</p><p class="mt-3 font-display text-3xl font-extrabold text-ink">{{ number_format($kpis['this_week'] ?? 0) }}</p></div>
                                <span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-50 text-amber-600"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><path d="M4 19.5h16M6.5 16V10m5 6V5m5 11v-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="m5 7 5-3 5 4 4-3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                            </div>
                            <p class="mt-2 text-[11px] text-slate-400">Akumulasi minggu ini</p>
                        </div>
                    </div>

                    <div class="mt-4 rounded-xl border border-[#e8eee9] bg-white p-5 shadow-panel md:p-6">
                        <div class="mb-5 flex flex-wrap items-start justify-between gap-3">
                            <div><h3 class="font-display text-sm font-bold text-ink">Tren Harian Mutu CPO</h3><p class="mt-1 text-xs text-slate-400">Perbandingan FFA dan moisture dari hasil analisis</p></div>
                            <div class="flex flex-wrap gap-4 text-[11px] font-semibold text-slate-500">
                                <span class="flex items-center gap-2"><i class="h-2.5 w-2.5 rounded-full bg-forest-600"></i>FFA (%)</span>
                                <span class="flex items-center gap-2"><i class="h-2.5 w-2.5 rounded-full bg-amber-400"></i>Moisture (%)</span>
                            </div>
                        </div>
                        <div class="relative h-[230px]">
                            <canvas id="qualityTrend" aria-label="Grafik tren harian mutu CPO"></canvas>
                            <p id="chartEmpty" class="pointer-events-none absolute inset-0 grid place-items-center text-xs text-slate-400">Belum ada data tren untuk ditampilkan.</p>
                        </div>
                    </div>
                </section>

                @if (in_array(auth()->user()->role, [\App\Models\User::ROLE_ANALIS_LAB], true))
                <section id="cpo" class="section-anchor">
                    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                        <div><p class="text-xs font-semibold uppercase tracking-[.12em] text-forest-600">Input hasil pengujian</p><h2 class="mt-1 font-display text-xl font-extrabold tracking-tight text-ink">Analisis CPO</h2></div>
                        <span class="rounded-full bg-forest-50 px-3 py-1.5 text-[11px] font-bold text-forest-700">FFA · Moisture · Dirt · DOBI</span>
                    </div>
                    <form action="{{ route('analisis-cpo.store') }}" method="POST" class="rounded-xl border border-[#e8eee9] bg-white p-5 shadow-panel md:p-6" x-data="cpoForm()">
                        @csrf
                        <div class="mb-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                            <label><span class="field-label">Tanggal sampling <b class="text-rose-500">*</b></span><input class="field" type="date" name="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}" required></label>
                            <label><span class="field-label">Jam sampling <b class="text-rose-500">*</b></span><input class="field" type="time" name="jam_sampling" value="{{ old('jam_sampling') }}" required></label>
                            <label class="sm:col-span-2"><span class="field-label">Lokasi tangki <b class="text-rose-500">*</b></span><select class="field" name="lokasi_tangki" required><option value="">Pilih lokasi</option>@foreach ($cpoTanks as $location)<option value="{{ $location }}" @selected(old('lokasi_tangki') === $location)>{{ $location }}</option>@endforeach</select></label>
                        </div>
                        <div class="grid gap-6 xl:grid-cols-[1fr_290px]">
                            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                                <label><span class="field-label">Volume titrasi (mL)</span><input class="field" type="number" step="any" min="0" name="vol_titrasi_ml" x-model.number="vol" value="{{ old('vol_titrasi_ml') }}" placeholder="0.00" required></label>
                                <label><span class="field-label">Normalitas</span><input class="field" type="number" step="any" min="0" name="normalitas" x-model.number="normality" value="{{ old('normalitas') }}" placeholder="0.1000" required></label>
                                <label><span class="field-label">Berat sampel (g)</span><input class="field" type="number" step="any" min="0.0001" name="berat_sampel_g" x-model.number="sample" value="{{ old('berat_sampel_g') }}" placeholder="5.00" required></label>
                                <label><span class="field-label">Berat cawan basah (g)</span><input class="field" type="number" step="any" min="0" name="berat_cawan_basah_g" x-model.number="wet" value="{{ old('berat_cawan_basah_g') }}" placeholder="0.0000" required></label>
                                <label><span class="field-label">Berat cawan kering (g)</span><input class="field" type="number" step="any" min="0" name="berat_cawan_kering_g" x-model.number="dry" value="{{ old('berat_cawan_kering_g') }}" placeholder="0.0000" required></label>
                                <label><span class="field-label">Berat kertas awal (g)</span><input class="field" type="number" step="any" min="0" name="berat_kertas_awal_g" x-model.number="paperStart" value="{{ old('berat_kertas_awal_g') }}" placeholder="0.0000" required></label>
                                <label><span class="field-label">Berat kertas akhir (g)</span><input class="field" type="number" step="any" min="0" name="berat_kertas_akhir_g" x-model.number="paperEnd" value="{{ old('berat_kertas_akhir_g') }}" placeholder="0.0000" required></label>
                                <label><span class="field-label">DOBI</span><input class="field" type="number" step="any" min="0" name="dobi" value="{{ old('dobi') }}" placeholder="0.00" required></label>
                            </div>
                            <div class="space-y-3 rounded-xl bg-[#f7f9f7] p-4">
                                <div class="flex items-center justify-between"><span class="text-xs font-semibold text-slate-600">Preview hasil</span><span class="text-[10px] font-medium text-slate-400">Otomatis</span></div>
                                <div class="rounded-lg border border-white bg-white p-3">
                                    <div class="flex items-center justify-between gap-2"><span class="text-xs text-slate-500">FFA</span><span class="rounded-full px-2 py-1 text-[10px] font-bold" :class="badge(ffa, {{ $ffaWarning }}, {{ $ffaCritical }})" x-text="status(ffa, {{ $ffaWarning }}, {{ $ffaCritical }})"></span></div>
                                    <p class="mt-1.5 font-display text-2xl font-extrabold" :class="textColor(ffa, {{ $ffaWarning }}, {{ $ffaCritical }})" x-text="show(ffa) + ' %'"></p>
                                    <p class="mt-1 text-[10px] text-slate-400">Waspada &gt; {{ number_format($ffaWarning, 2) }}% · Kritis &gt; {{ number_format($ffaCritical, 2) }}%</p>
                                </div>
                                <div class="rounded-lg border border-white bg-white p-3">
                                    <div class="flex items-center justify-between gap-2"><span class="text-xs text-slate-500">Moisture CPO</span><span class="rounded-full px-2 py-1 text-[10px] font-bold" :class="badge(moisture, {{ $cpoMoistureLimit }}, {{ $cpoMoistureLimit }})" x-text="status(moisture, {{ $cpoMoistureLimit }}, {{ $cpoMoistureLimit }})"></span></div>
                                    <p class="mt-1.5 font-display text-2xl font-extrabold" :class="textColor(moisture, {{ $cpoMoistureLimit }}, {{ $cpoMoistureLimit }})" x-text="show(moisture) + ' %'"></p>
                                    <p class="mt-1 text-[10px] text-slate-400">Batas maksimum {{ number_format($cpoMoistureLimit, 4) }}%</p>
                                </div>
                                <div class="rounded-lg border border-white bg-white p-3">
                                    <div class="flex items-center justify-between gap-2"><span class="text-xs text-slate-500">Dirt CPO</span><span class="rounded-full px-2 py-1 text-[10px] font-bold" :class="badge(dirt, {{ $cpoDirtLimit }}, {{ $cpoDirtLimit }})" x-text="status(dirt, {{ $cpoDirtLimit }}, {{ $cpoDirtLimit }})"></span></div>
                                    <p class="mt-1.5 font-display text-2xl font-extrabold" :class="textColor(dirt, {{ $cpoDirtLimit }}, {{ $cpoDirtLimit }})" x-text="show(dirt) + ' %'"></p>
                                    <p class="mt-1 text-[10px] text-slate-400">Batas maksimum {{ number_format($cpoDirtLimit, 4) }}%</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                            <p class="text-[11px] text-slate-400"><span class="text-rose-500">*</span> Wajib diisi. Hasil preview tidak menggantikan verifikasi analis.</p>
                            <button class="inline-flex items-center gap-2 rounded-lg bg-forest-700 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-forest-900 focus:outline-none focus:ring-4 focus:ring-forest-100" type="submit">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"><path d="M5 4h12l3 3v13H4V4h1Zm3 0v5h8V4M8 20v-7h8v7" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
                                Simpan Analisis CPO
                            </button>
                        </div>
                    </form>
                </section>
                @endif

                @if (in_array(auth()->user()->role, [\App\Models\User::ROLE_ANALIS_LAB], true))
                <section id="kernel" class="section-anchor">
                    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                        <div><p class="text-xs font-semibold uppercase tracking-[.12em] text-forest-600">Input hasil pengujian</p><h2 class="mt-1 font-display text-xl font-extrabold tracking-tight text-ink">Analisis Kernel</h2></div>
                        <span class="rounded-full bg-amber-50 px-3 py-1.5 text-[11px] font-bold text-amber-700">Moisture · Dirt · Broken Kernel</span>
                    </div>
                    <form action="{{ route('analisis-kernel.store') }}" method="POST" class="rounded-xl border border-[#e8eee9] bg-white p-5 shadow-panel md:p-6">
                        @csrf
                        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                            <label><span class="field-label">Tanggal sampling <b class="text-rose-500">*</b></span><input class="field" type="date" name="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}" required></label>
                            <label><span class="field-label">Jam sampling <b class="text-rose-500">*</b></span><input class="field" type="time" name="jam_sampling" value="{{ old('jam_sampling') }}" required></label>
                            <label><span class="field-label">Lokasi silo <b class="text-rose-500">*</b></span><select class="field" name="lokasi_silo" required><option value="">Pilih lokasi</option>@foreach ($kernelSilos as $location)<option value="{{ $location }}" @selected(old('lokasi_silo') === $location)>{{ $location }}</option>@endforeach</select></label>
                            <label><span class="field-label">Moisture (%) <b class="text-rose-500">*</b></span><input class="field" type="number" step="any" min="0" max="100" name="moisture_pct" value="{{ old('moisture_pct') }}" placeholder="0.00" required></label>
                            <label><span class="field-label">Dirt (%) <b class="text-rose-500">*</b></span><input class="field" type="number" step="any" min="0" max="100" name="dirt_pct" value="{{ old('dirt_pct') }}" placeholder="0.00" required></label>
                            <label><span class="field-label">Broken kernel (%) <b class="text-rose-500">*</b></span><input class="field" type="number" step="any" min="0" max="100" name="broken_kernel_pct" value="{{ old('broken_kernel_pct') }}" placeholder="0.00" required></label>
                        </div>
                        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                            <p class="text-[11px] text-slate-400">Status batas mutu mengikuti spesifikasi yang dikirim dari backend.</p>
                            <button class="rounded-lg bg-forest-700 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-forest-900 focus:outline-none focus:ring-4 focus:ring-forest-100" type="submit">Simpan Analisis Kernel</button>
                        </div>
                    </form>
                </section>
                @endif

                @if (in_array(auth()->user()->role, [\App\Models\User::ROLE_ANALIS_LAB], true))
                <section id="losses" class="section-anchor">
                    <div class="mb-4">
                        <p class="text-xs font-semibold uppercase tracking-[.12em] text-forest-600">Input hasil pengujian</p>
                        <h2 class="mt-1 font-display text-xl font-extrabold tracking-tight text-ink">Oil &amp; Kernel Losses</h2>
                        <p class="mt-1 text-sm text-slate-500">Catat kehilangan minyak dan kernel berdasarkan shift serta titik sampling.</p>
                    </div>
                    <div class="grid gap-5 xl:grid-cols-2">
                        <form action="{{ route('oil-losses.store') }}" method="POST" class="rounded-xl border border-[#e8eee9] bg-white p-5 shadow-panel md:p-6" x-data="oilLossForm()">
                            @csrf
                            <div class="mb-4 flex items-center justify-between">
                                <div><h3 class="font-display text-sm font-bold text-ink">Analisis Oil Loss</h3><p class="mt-1 text-[11px] text-slate-400">Preview ODM dan OWM otomatis</p></div>
                                <span class="grid h-9 w-9 place-items-center rounded-lg bg-orange-50 text-orange-600"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><path d="M12 3.5c-2.7 3.4-6.5 7.5-6.5 11.1a6.5 6.5 0 0 0 13 0C18.5 11 14.7 6.9 12 3.5Z" stroke="currentColor" stroke-width="1.7"/></svg></span>
                            </div>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <label><span class="field-label">Tanggal <b class="text-rose-500">*</b></span><input class="field" type="date" name="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}" required></label>
                                <label><span class="field-label">Shift <b class="text-rose-500">*</b></span><select class="field" name="shift" required><option value="">Pilih shift</option>@foreach (['Shift 1', 'Shift 2'] as $shift)<option value="{{ $shift }}" @selected(old('shift') === $shift)>{{ $shift }}</option>@endforeach</select></label>
                                <label class="sm:col-span-2"><span class="field-label">Titik sampel <b class="text-rose-500">*</b></span><select class="field" name="titik_sampel" x-model="point" required><option value="">Pilih titik sampel</option>@foreach (['Condensate', 'EFB', 'Press Cake / Fibre', 'Nut', 'Sludge Centrifuge'] as $point)<option value="{{ $point }}" @selected(old('titik_sampel') === $point)>{{ $point }}</option>@endforeach</select></label>
                                <label><span class="field-label">Berat labu kosong (g)</span><input class="field" type="number" step="any" min="0" name="berat_labu_kosong_g" x-model.number="flask" value="{{ old('berat_labu_kosong_g') }}" placeholder="0.0000" required></label>
                                <label><span class="field-label">Berat labu + minyak (g)</span><input class="field" type="number" step="any" min="0" name="berat_labu_minyak_g" x-model.number="flaskOil" value="{{ old('berat_labu_minyak_g') }}" placeholder="0.0000" required></label>
                                <label><span class="field-label">Berat sampel kering (g)</span><input class="field" type="number" step="any" min="0.0001" name="berat_sampel_kering_g" x-model.number="drySample" value="{{ old('berat_sampel_kering_g') }}" placeholder="0.0000" required></label>
                                <label><span class="field-label">Moisture (%)</span><input class="field" type="number" step="any" min="0" max="100" name="moisture_pct" x-model.number="moisture" value="{{ old('moisture_pct') }}" placeholder="0.00" required></label>
                            </div>
                            <div class="mt-4 grid grid-cols-2 gap-3">
                                <div class="rounded-lg bg-[#f7f9f7] p-3"><div class="flex items-center justify-between gap-1"><span class="text-[11px] font-semibold text-slate-500">ODM (%)</span><span class="rounded-full px-2 py-1 text-[9px] font-bold" :class="applicable('Press Cake / Fibre') ? badge(odm, {{ $odmLimit }}, {{ $odmLimit }}) : 'bg-slate-100 text-slate-400'" x-text="applicable('Press Cake / Fibre') ? status(odm, {{ $odmLimit }}, {{ $odmLimit }}) : '—'"></span></div><p class="mt-1 font-display text-xl font-extrabold" :class="applicable('Press Cake / Fibre') ? textColor(odm, {{ $odmLimit }}, {{ $odmLimit }}) : 'text-slate-400'" x-text="show(odm) + ' %'"></p><p class="mt-1 text-[9px] text-slate-400">Kritis fibre &gt; {{ number_format($odmLimit, 2) }}%</p></div>
                                <div class="rounded-lg bg-[#f7f9f7] p-3"><div class="flex items-center justify-between gap-1"><span class="text-[11px] font-semibold text-slate-500">OWM (%)</span><span class="rounded-full px-2 py-1 text-[9px] font-bold" :class="applicable('Sludge Centrifuge') ? badge(owm, {{ $owmLimit }}, {{ $owmLimit }}) : 'bg-slate-100 text-slate-400'" x-text="applicable('Sludge Centrifuge') ? status(owm, {{ $owmLimit }}, {{ $owmLimit }}) : '—'"></span></div><p class="mt-1 font-display text-xl font-extrabold" :class="applicable('Sludge Centrifuge') ? textColor(owm, {{ $owmLimit }}, {{ $owmLimit }}) : 'text-slate-400'" x-text="show(owm) + ' %'"></p><p class="mt-1 text-[9px] text-slate-400">Kritis sludge &gt; {{ number_format($owmLimit, 2) }}%</p></div>
                            </div>
                            <button class="mt-4 w-full rounded-lg bg-forest-700 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-forest-900 focus:outline-none focus:ring-4 focus:ring-forest-100" type="submit">Simpan Oil Loss</button>
                        </form>

                        <form action="{{ route('kernel-losses.store') }}" method="POST" class="rounded-xl border border-[#e8eee9] bg-white p-5 shadow-panel md:p-6">
                            @csrf
                            <div class="mb-4 flex items-center justify-between">
                                <div><h3 class="font-display text-sm font-bold text-ink">Analisis Kernel Loss</h3><p class="mt-1 text-[11px] text-slate-400">Losses pada setiap titik pemisahan kernel</p></div>
                                <span class="grid h-9 w-9 place-items-center rounded-lg bg-amber-50 text-amber-700"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><path d="M12 3.5 19 7v5.5c0 4.1-2.8 6.8-7 8-4.2-1.2-7-3.9-7-8V7l7-3.5Z" stroke="currentColor" stroke-width="1.7"/><path d="M12 8v4m0 3h.01" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                            </div>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <label><span class="field-label">Tanggal <b class="text-rose-500">*</b></span><input class="field" type="date" name="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}" required></label>
                                <label><span class="field-label">Shift <b class="text-rose-500">*</b></span><select class="field" name="shift" required><option value="">Pilih shift</option>@foreach (['Shift 1', 'Shift 2'] as $shift)<option value="{{ $shift }}" @selected(old('shift') === $shift)>{{ $shift }}</option>@endforeach</select></label>
                                <label class="sm:col-span-2"><span class="field-label">Titik sampel <b class="text-rose-500">*</b></span><select class="field" name="titik_sampel" required><option value="">Pilih titik sampel</option>@foreach (['Fibre Cyclone', 'LTDS 1', 'LTDS 2', 'Claybath', 'Hydrocyclone'] as $point)<option value="{{ $point }}" @selected(old('titik_sampel') === $point)>{{ $point }}</option>@endforeach</select></label>
                                <label class="sm:col-span-2"><span class="field-label">Kernel losses (%) <b class="text-rose-500">*</b></span><div class="relative"><input class="field pr-10" type="number" step="any" min="0" max="100" name="losses_pct" value="{{ old('losses_pct') }}" placeholder="0.00" required><span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400">%</span></div></label>
                            </div>
                            <div class="mt-4 flex gap-2 rounded-lg border border-blue-100 bg-blue-50 px-3 py-2.5 text-[11px] leading-relaxed text-blue-800"><svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7"/><path d="M12 11v5m0-8h.01" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>Ambang batas kernel losses belum ditentukan di spesifikasi. Status hasil ditampilkan sesuai data dari backend.</div>
                            <button class="mt-4 w-full rounded-lg bg-forest-700 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-forest-900 focus:outline-none focus:ring-4 focus:ring-forest-100" type="submit">Simpan Kernel Loss</button>
                        </form>
                    </div>
                </section>
                @endif

                <section id="history" class="section-anchor pb-8">
                    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                        <div><p class="text-xs font-semibold uppercase tracking-[.12em] text-forest-600">Catatan terbaru</p><h2 class="mt-1 font-display text-xl font-extrabold tracking-tight text-ink">Riwayat Analisis</h2><p class="mt-1 text-sm text-slate-500">Hasil pengujian laboratorium terbaru.</p></div>
                        <span class="rounded-lg border border-[#e3eae5] bg-white px-3 py-2 text-[11px] font-semibold text-slate-500">{{ is_countable($recentAnalyses) ? count($recentAnalyses) : $recentAnalyses->count() }} data terbaru</span>
                    </div>
                    <div class="overflow-hidden rounded-xl border border-[#e8eee9] bg-white shadow-panel">
                        <div class="table-scroll">
                            <table class="w-full text-left text-xs">
                                <thead class="border-b border-slate-100 bg-[#f8faf8] text-[10px] font-bold uppercase tracking-[.08em] text-slate-500">
                                    <tr><th class="px-5 py-3.5">Tanggal / Jam</th><th class="px-5 py-3.5">Jenis analisis</th><th class="px-5 py-3.5">Lokasi / titik sampel</th><th class="px-5 py-3.5">Parameter utama</th><th class="px-5 py-3.5">Hasil</th><th class="px-5 py-3.5">Status</th><th class="px-5 py-3.5">{{ auth()->user()->hasRole(\App\Models\User::ROLE_ADMIN_IT) ? 'Akses' : 'Aksi' }}</th></tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse ($recentAnalyses as $analysis)
                                        <tr class="transition hover:bg-slate-50/70">
                                            <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-700">{{ data_get($analysis, 'tanggal') ? \Illuminate\Support\Carbon::parse(data_get($analysis, 'tanggal'))->format('d M Y') : '—' }}<span class="mt-1 block text-[10px] text-slate-400">{{ data_get($analysis, 'jam_sampling', '—') }}</span></td>
                                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ data_get($analysis, 'jenis_analisis', '—') }}</td>
                                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ data_get($analysis, 'lokasi_tangki', data_get($analysis, 'lokasi_silo', data_get($analysis, 'titik_sampel', '—'))) }}</td>
                                            <td class="whitespace-nowrap px-5 py-4 text-slate-500">{{ data_get($analysis, 'parameter_utama', '—') }}</td>
                                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-700">{{ data_get($analysis, 'hasil', '—') }}</td>
                                            <td class="whitespace-nowrap px-5 py-4">
                                                @if (data_get($analysis, 'status') === 'approved')
                                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-forest-50 px-2.5 py-1 text-[10px] font-bold text-forest-700"><i class="h-1.5 w-1.5 rounded-full bg-forest-500"></i>Approved</span>
                                                @else
                                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-bold text-amber-700"><i class="h-1.5 w-1.5 rounded-full bg-amber-500"></i>Draft</span>
                                                @endif
                                            </td>
                                            <td class="whitespace-nowrap px-5 py-4">
                                                @if (auth()->user()->hasRole(\App\Models\User::ROLE_ADMIN_IT))
                                                    <span class="text-[10px] font-semibold text-slate-400">Baca saja</span>
                                                @else
                                                    @can('update', data_get($analysis, 'record'))
                                                        <a href="{{ route(data_get($analysis, 'edit_route'), data_get($analysis, 'id')) }}" class="mr-2 inline-flex rounded-md border border-slate-200 px-2.5 py-1.5 text-[10px] font-bold text-slate-600 hover:bg-slate-50">Edit</a>
                                                    @endcan
                                                    @if (data_get($analysis, 'status') === 'draft')
                                                        @can('approve', data_get($analysis, 'record'))
                                                            <form method="POST" action="{{ route(data_get($analysis, 'approve_route'), data_get($analysis, 'id')) }}" class="inline">
                                                                @csrf
                                                                <button type="submit" class="inline-flex rounded-md bg-forest-700 px-2.5 py-1.5 text-[10px] font-bold text-white hover:bg-forest-900">Approve</button>
                                                            </form>
                                                        @endcan
                                                    @elseif (! auth()->user()->hasRole(\App\Models\User::ROLE_ASISTEN_LAB))
                                                        <span class="text-[10px] text-slate-400">Terkunci</span>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="7" class="px-5 py-12 text-center">
                                            <span class="mx-auto grid h-11 w-11 place-items-center rounded-full bg-slate-50 text-slate-400"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><path d="M5 4.5h14v16H5zM8 8h8M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                            <p class="mt-3 text-xs font-semibold text-slate-600">Belum ada riwayat analisis</p><p class="mt-1 text-[11px] text-slate-400">Data hasil pengujian akan muncul setelah disimpan.</p>
                                        </td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
                <footer class="border-t border-[#e7ece8] pb-5 pt-4 text-center text-[10px] text-slate-400">SIMLAB PKS · Sistem Informasi Laboratorium Pabrik Kelapa Sawit</footer>
            </div>
        </main>
    </div>

    <script>
        function labMetrics() {
            return {
                show(value) { return Number.isFinite(value) ? value.toFixed(3) : '—'; },
                status(value, warning, critical) {
                    if (!Number.isFinite(value)) return 'Menunggu input';
                    if (value > critical) return 'Out of Spec';
                    if (value > warning) return 'Waspada';
                    return 'Normal';
                },
                badge(value, warning, critical) {
                    if (!Number.isFinite(value)) return 'bg-slate-100 text-slate-500';
                    if (value > critical) return 'bg-rose-100 text-rose-700';
                    if (value > warning) return 'bg-amber-100 text-amber-700';
                    return 'bg-forest-100 text-forest-700';
                },
                textColor(value, warning, critical) {
                    if (!Number.isFinite(value)) return 'text-slate-300';
                    if (value > critical) return 'text-rose-600';
                    if (value > warning) return 'text-amber-600';
                    return 'text-ink';
                },
                numeric(value) { return value === '' || value === null || value === undefined ? NaN : Number(value); }
            };
        }

        function cpoForm() {
            return {
                ...labMetrics(),
                vol: @json(old('vol_titrasi_ml', '')),
                normality: @json(old('normalitas', '')),
                sample: @json(old('berat_sampel_g', '')),
                wet: @json(old('berat_cawan_basah_g', '')),
                dry: @json(old('berat_cawan_kering_g', '')),
                paperStart: @json(old('berat_kertas_awal_g', '')),
                paperEnd: @json(old('berat_kertas_akhir_g', '')),
                get ffa() {
                    const sample = this.numeric(this.sample);
                    return sample > 0 ? (this.numeric(this.vol) * this.numeric(this.normality) * 25.6) / sample : NaN;
                },
                get moisture() {
                    const sample = this.numeric(this.sample);
                    return sample > 0 ? ((this.numeric(this.wet) - this.numeric(this.dry)) / sample) * 100 : NaN;
                },
                get dirt() {
                    const sample = this.numeric(this.sample);
                    return sample > 0 ? ((this.numeric(this.paperEnd) - this.numeric(this.paperStart)) / sample) * 100 : NaN;
                }
            };
        }

        function oilLossForm() {
            return {
                ...labMetrics(),
                point: @json(old('titik_sampel', '')),
                flask: @json(old('berat_labu_kosong_g', '')),
                flaskOil: @json(old('berat_labu_minyak_g', '')),
                drySample: @json(old('berat_sampel_kering_g', '')),
                moisture: @json(old('moisture_pct', '')),
                get odm() {
                    const sample = this.numeric(this.drySample);
                    return sample > 0 ? ((this.numeric(this.flaskOil) - this.numeric(this.flask)) / sample) * 100 : NaN;
                },
                get owm() {
                    const moisture = this.numeric(this.moisture);
                    return Number.isFinite(this.odm) && Number.isFinite(moisture) ? this.odm * ((100 - moisture) / 100) : NaN;
                },
                applicable(point) { return this.point === point; }
            };
        }

        document.addEventListener('DOMContentLoaded', function () {
            const labels = @json($trendLabels);
            const ffaData = @json($trendFfa);
            const moistureData = @json($trendMoisture);
            const canvas = document.getElementById('qualityTrend');
            const empty = document.getElementById('chartEmpty');
            if (canvas && window.Chart) {
                const hasData = labels.length > 0 && (ffaData.length > 0 || moistureData.length > 0);
                empty.classList.toggle('hidden', hasData);
                new Chart(canvas, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [
                            { label: 'FFA (%)', data: ffaData, borderColor: '#25814e', backgroundColor: 'rgba(37,129,78,.08)', borderWidth: 2, pointRadius: 3, pointBackgroundColor: '#25814e', tension: .35, fill: true },
                            { label: 'Moisture (%)', data: moistureData, borderColor: '#f4b740', backgroundColor: 'rgba(244,183,64,.04)', borderWidth: 2, pointRadius: 3, pointBackgroundColor: '#f4b740', tension: .35 }
                        ]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { display: false }, tooltip: { backgroundColor: '#17251f', padding: 10, titleFont: { family: 'DM Sans' }, bodyFont: { family: 'DM Sans' } } },
                        scales: {
                            x: { grid: { display: false }, ticks: { color: '#91a097', font: { family: 'DM Sans', size: 10 } }, border: { display: false } },
                            y: { beginAtZero: true, grid: { color: '#edf1ee' }, ticks: { color: '#91a097', font: { family: 'DM Sans', size: 10 } }, border: { display: false } }
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>
