<section>
    <header>
        <h3 class="text-base font-bold text-gray-800 dark:text-gray-100">Informasi Profil</h3>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Perbarui nama dan alamat email akunmu.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 max-w-xl space-y-5">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="form-label">Nama</label>
            <input id="name" name="name" type="text" class="form-input" value="{{ old('name', $user->name) }}" required autocomplete="name">
            @error('name') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" name="email" type="email" class="form-input" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @error('email') <p class="form-error">{{ $message }}</p> @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                    Email kamu belum terverifikasi.
                    <button form="send-verification" class="font-semibold text-primary-600 hover:underline dark:text-primary-400">Kirim ulang email verifikasi.</button>
                </p>

                @if (session('status') === 'verification-link-sent')
                    <p class="mt-2 text-sm font-medium text-emerald-600 dark:text-emerald-400">Link verifikasi baru sudah dikirim ke email kamu.</p>
                @endif
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn-primary"><x-icon name="check" class="h-4 w-4" /> Simpan</button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)"
                   class="text-sm font-medium text-emerald-600 dark:text-emerald-400">Tersimpan.</p>
            @endif
        </div>
    </form>
</section>
