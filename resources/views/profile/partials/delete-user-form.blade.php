<section x-data="{ confirmOpen: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }">
    <header>
        <h3 class="text-base font-bold text-red-600 dark:text-red-400">Hapus Akun</h3>
        <p class="mt-1 max-w-xl text-sm text-gray-500 dark:text-gray-400">
            Setelah akun dihapus, semua datanya hilang permanen dan kamu tidak bisa login lagi.
        </p>
    </header>

    <button type="button" @click="confirmOpen = true" class="btn-danger mt-6">
        <x-icon name="trash" class="h-4 w-4" /> Hapus Akun Saya
    </button>

    <x-confirm-modal show="confirmOpen" title="Hapus akunmu?" icon="trash">
        Masukkan password untuk mengonfirmasi. Tindakan ini tidak bisa dibatalkan.

        <form id="delete-account-form" method="post" action="{{ route('profile.destroy') }}" class="mt-4 text-left">
            @csrf
            @method('delete')
            <label for="delete_password" class="sr-only">Password</label>
            <input id="delete_password" name="password" type="password" placeholder="Password" class="form-input" x-init="$watch('confirmOpen', open => open && $nextTick(() => $el.focus()))">
            @foreach ($errors->userDeletion->get('password') as $message) <p class="form-error">{{ $message }}</p> @endforeach
        </form>

        <x-slot:actions>
            <button type="submit" form="delete-account-form" class="btn-danger w-1/2">Ya, Hapus</button>
        </x-slot:actions>
    </x-confirm-modal>
</section>
