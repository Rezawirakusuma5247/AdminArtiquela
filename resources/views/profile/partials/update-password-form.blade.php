<section>
    <header>
        <h3 class="text-base font-bold text-gray-800 dark:text-gray-100">Ganti Password</h3>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Gunakan password yang panjang dan acak supaya akunmu tetap aman.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 max-w-xl space-y-5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="form-label">Password Saat Ini</label>
            <input id="update_password_current_password" name="current_password" type="password" class="form-input" autocomplete="current-password">
            @foreach ($errors->updatePassword->get('current_password') as $message) <p class="form-error">{{ $message }}</p> @endforeach
        </div>

        <div>
            <label for="update_password_password" class="form-label">Password Baru</label>
            <input id="update_password_password" name="password" type="password" class="form-input" autocomplete="new-password">
            @foreach ($errors->updatePassword->get('password') as $message) <p class="form-error">{{ $message }}</p> @endforeach
        </div>

        <div>
            <label for="update_password_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-input" autocomplete="new-password">
            @foreach ($errors->updatePassword->get('password_confirmation') as $message) <p class="form-error">{{ $message }}</p> @endforeach
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn-primary"><x-icon name="lock" class="h-4 w-4" /> Ganti Password</button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)"
                   class="text-sm font-medium text-emerald-600 dark:text-emerald-400">Password berhasil diganti.</p>
            @endif
        </div>
    </form>
</section>
