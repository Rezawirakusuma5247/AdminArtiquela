import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';
import pageTabs from './page-tabs';

window.Alpine = Alpine;
window.Livewire = Livewire;

// Daftarkan komponen Alpine sebelum DOMContentLoaded. Livewire 4 (ESM) otomatis
// menjalankan Livewire.start() saat itu, jadi jangan panggil start() lagi di
// sini: memanggilnya dua kali memicu error "Cannot redefine property: $persist".
Alpine.data('pageTabs', pageTabs);
