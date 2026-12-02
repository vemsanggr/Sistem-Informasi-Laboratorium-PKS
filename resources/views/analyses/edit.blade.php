<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit {{ $title }} | SIMLAB PKS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
    <main class="mx-auto max-w-3xl px-4 py-10">
        <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-forest-700 hover:underline">&larr; Kembali ke dashboard</a>
        <section class="mt-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-panel md:p-8">
            <div class="mb-6">
                <p class="text-xs font-bold uppercase tracking-wider text-forest-600">Koreksi data laboratorium</p>
                <h1 class="mt-1 font-display text-2xl font-extrabold">{{ $title }}</h1>
                <p class="mt-2 text-sm text-slate-500">Status saat ini: <span class="font-semibold">{{ $analysis->status }}</span></p>
            </div>
            @if ($errors->any())
                <div role="alert" class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            <form method="POST" action="{{ route($updateRoute, $analysis->id) }}" class="space-y-4">
                @csrf
                @method('PATCH')
                @foreach ($fields as $name => $field)
                    <label class="block">
                        <span class="mb-1.5 block text-sm font-semibold text-slate-600">{{ $field['label'] }}</span>
                        @if ($field['type'] === 'select')
                            <select class="field" name="{{ $name }}" required>
                                @foreach ($field['options'] as $option)
                                    <option value="{{ $option }}" @selected(old($name, $analysis->{$name}) === $option)>{{ $option }}</option>
                                @endforeach
                            </select>
                        @else
                            <input class="field" type="{{ $field['type'] }}" name="{{ $name }}" value="{{ old($name, $analysis->{$name}) }}" step="{{ $field['type'] === 'number' ? 'any' : '' }}" required>
                        @endif
                    </label>
                @endforeach
                <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-5">
                    <a href="{{ route('dashboard') }}" class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600">Batal</a>
                    <button class="rounded-lg bg-forest-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-forest-900" type="submit">Simpan Perubahan</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
