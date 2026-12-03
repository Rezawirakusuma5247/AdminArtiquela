{{--
    Modal hapus. Butuh state Alpine di parent: deleteOpen, deleteUrl, deleteName.
    Contoh tombol: @click="deleteOpen = true; deleteUrl = '...'; deleteName = '...'"
--}}
<x-confirm-modal show="deleteOpen" title="Konfirmasi Hapus" icon="trash">
    Yakin ingin menghapus <span class="font-semibold text-gray-700 dark:text-gray-200" x-text="deleteName"></span>?
    Tindakan ini tidak bisa dibatalkan.
    {{ $slot }}

    <x-slot:actions>
        <form method="POST" :action="deleteUrl" class="w-1/2">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-danger w-full">Ya, Hapus</button>
        </form>
    </x-slot:actions>
</x-confirm-modal>
