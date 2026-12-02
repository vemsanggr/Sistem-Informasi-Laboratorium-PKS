<x-guest-layout>
    <div class="mb-8 text-center">
        <div class="mx-auto mb-5 flex w-full max-w-[380px] items-center justify-center rounded-2xl border border-slate-800 bg-slate-950 p-4 shadow-lg shadow-black/10 sm:p-5">
            @if (file_exists(public_path('images/prime-agri-logo.png')))
                <img
                    src="{{ asset('images/prime-agri-logo.png') }}"
                    alt="Prime Agri Resources Logo"
                    class="block h-auto w-full max-w-[360px] object-contain"
                >
            @else
                <span class="text-left font-display text-sm font-extrabold leading-tight tracking-[0.12em] text-white sm:text-base">
                    <span class="block">PRIME AGRI</span>
                    <span class="mt-1 block text-teal-300">RESOURCES</span>
                </span>
            @endif
        </div>

        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-forest-700">
            Sistem Informasi Laboratorium PKS
        </p>
        <p class="mt-2 text-sm text-slate-500">
            Masuk untuk melanjutkan ke dashboard laboratorium.
        </p>
    </div>

    <x-auth-session-status class="mb-5 text-center !text-forest-700" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" class="!text-slate-700" />
            <x-text-input
                id="email"
                class="mt-2 block w-full !border-slate-300 !bg-white !text-slate-900 placeholder:!text-slate-400 focus:!border-forest-600 focus:!ring-forest-600"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="nama@perusahaan.com"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2 !text-rose-300" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" class="!text-slate-700" />
            <x-text-input
                id="password"
                class="mt-2 block w-full !border-slate-300 !bg-white !text-slate-900 placeholder:!text-slate-400 focus:!border-forest-600 focus:!ring-forest-600"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2 !text-rose-300" />
        </div>

        <div class="flex items-center justify-between gap-4">
            <label for="remember_me" class="inline-flex items-center gap-2.5 text-sm text-slate-600">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-slate-300 bg-white text-forest-700 shadow-sm focus:ring-forest-600 focus:ring-offset-white"
                    name="remember"
                >
                <span>{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a
                    class="text-sm font-medium text-forest-700 underline-offset-4 transition hover:text-forest-900 hover:underline focus:outline-none focus:ring-2 focus:ring-forest-600 focus:ring-offset-2 focus:ring-offset-white"
                    href="{{ route('password.request') }}"
                >
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <x-primary-button class="w-full justify-center !rounded-xl !border-forest-700 !bg-forest-700 px-4 py-3 !text-sm !font-bold !tracking-wide !text-white shadow-lg shadow-forest-900/15 transition hover:!border-forest-900 hover:!bg-forest-900 focus:!bg-forest-900 focus:!ring-forest-600 focus:!ring-offset-white active:!bg-forest-900">
            {{ __('Log in') }}
        </x-primary-button>
    </form>
</x-guest-layout>
