<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Pengguna | SIMLAB PKS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
    <main class="mx-auto max-w-7xl space-y-6 px-4 py-8 md:px-8">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-forest-700 hover:underline">&larr; Dashboard</a>
                <h1 class="mt-2 font-display text-2xl font-extrabold">Manajemen Pengguna</h1>
                <p class="mt-1 text-sm text-slate-500">Khusus Admin IT. Perubahan role dan status akun berlaku langsung.</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold">Keluar</button></form>
        </header>

        @if (session('success'))
            <div role="status" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-panel md:p-6">
            <h2 class="font-display text-lg font-bold">Tambah Akun</h2>
            <form method="POST" action="{{ route('users.store') }}" class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @csrf
                <label><span class="field-label">Nama</span><input class="field" name="name" value="{{ old('name') }}" required maxlength="255"></label>
                <label><span class="field-label">Email</span><input class="field" type="email" name="email" value="{{ old('email') }}" required></label>
                <label><span class="field-label">Role</span><select class="field" name="role" required>@foreach ($roles as $role)<option value="{{ $role }}">{{ \App\Models\User::ROLE_LABELS[$role] ?? $role }}</option>@endforeach</select></label>
                <label><span class="field-label">Password sementara (minimal 8 karakter)</span><input class="field" type="password" name="password" minlength="8" required autocomplete="new-password"></label>
                <label><span class="field-label">Konfirmasi password</span><input class="field" type="password" name="password_confirmation" required autocomplete="new-password"></label>
                <label><span class="field-label">Status akun</span><select class="field" name="is_active" required><option value="1">Aktif</option><option value="0">Nonaktif</option></select></label>
                <div class="sm:col-span-2 xl:col-span-3 flex justify-end"><button class="rounded-lg bg-forest-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-forest-900">Buat Akun</button></div>
            </form>
        </section>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-panel">
            <div class="border-b border-slate-100 px-5 py-4"><h2 class="font-display font-bold">Akun Terdaftar</h2></div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1050px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Nama / Email</th><th class="px-5 py-3">Role</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Ubah Akun</th><th class="px-5 py-3">Reset Password</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $user)
                            <tr class="align-top">
                                <td class="px-5 py-4"><p class="font-semibold">{{ $user->name }}</p><p class="mt-1 text-xs text-slate-500">{{ $user->email }}</p></td>
                                <td class="px-5 py-4"><span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold">{{ \App\Models\User::ROLE_LABELS[$user->role] ?? $user->role }}</span></td>
                                <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $user->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td class="px-5 py-4">
                                    <form method="POST" action="{{ route('users.update', $user) }}" class="grid grid-cols-2 gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input class="field col-span-2" name="name" value="{{ $user->name }}" required>
                                        <input class="field col-span-2" type="email" name="email" value="{{ $user->email }}" required>
                                        <select class="field" name="role" required>@foreach ($roles as $role)<option value="{{ $role }}" @selected($user->role === $role)>{{ $role }}</option>@endforeach</select>
                                        <select class="field" name="is_active" required><option value="1" @selected($user->is_active)>Aktif</option><option value="0" @selected(! $user->is_active)>Nonaktif</option></select>
                                        <button class="col-span-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold hover:bg-slate-50">Simpan Akun</button>
                                    </form>
                                </td>
                                <td class="px-5 py-4">
                                    <form method="POST" action="{{ route('users.password', $user) }}" class="space-y-2">
                                        @csrf
                                        <input class="field" type="password" name="password" placeholder="Password baru (8+)" minlength="8" required autocomplete="new-password">
                                        <input class="field" type="password" name="password_confirmation" placeholder="Ulangi password" minlength="8" required autocomplete="new-password">
                                        <button class="w-full rounded-lg bg-amber-50 px-3 py-2 text-xs font-bold text-amber-800 hover:bg-amber-100">Reset Password</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-5 py-4">{{ $users->links() }}</div>
        </section>
    </main>
</body>
</html>
