<x-guest-layout title="Login">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-800 dark:text-gray-100">Selamat datang kembali</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Masuk untuk melanjutkan ke panel admin.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5" x-data="{ show: false, submitting: false }" @submit="submitting = true">
        @csrf

        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="nama@domain.com" class="form-input">
            @error('email') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <div class="mb-1.5 flex items-center justify-between">
                <label for="password" class="form-label mb-0">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-primary-600 hover:underline dark:text-primary-400" href="{{ route('password.request') }}">Lupa password?</a>
                @endif
            </div>
            <div class="relative">
                <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password"
                       placeholder="••••••••" class="form-input pr-16">
                <button type="button" @click="show = !show" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-100" x-text="show ? 'Sembunyi' : 'Lihat'">Lihat</button>
            </div>
            @error('password') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <label for="remember_me" class="flex cursor-pointer items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
            <input id="remember_me" type="checkbox" name="remember" class="form-checkbox">
            Ingat saya di perangkat ini
        </label>

        <button type="submit" class="btn-primary w-full py-3 text-sm" :disabled="submitting">
            <span x-show="!submitting">Masuk</span>
            <span x-show="submitting" x-cloak>Memproses...</span>
        </button>

        @if (config('admin.registration') && Route::has('register'))
            <p class="text-center text-sm text-gray-500 dark:text-gray-400">
                Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-primary-600 hover:underline dark:text-primary-400">Daftar</a>
            </p>
        @endif
    </form>
</x-guest-layout>
