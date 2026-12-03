@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    @php
        $activeTab = match (true) {
            $errors->updatePassword->isNotEmpty() || session('status') === 'password-updated' => 'keamanan',
            $errors->userDeletion->isNotEmpty() => 'hapus-akun',
            default => null,
        };
    @endphp

    <x-page-header title="Profil Saya" description="Kelola informasi akun dan keamanan login kamu." />

    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Ringkasan akun -->
        <div class="card card-body h-fit">
            <div class="flex flex-col items-center text-center">
                <span class="avatar h-20 w-20 rounded-2xl text-2xl">{{ $user->initials }}</span>
                <p class="mt-4 text-lg font-bold text-gray-800 dark:text-gray-100">{{ $user->name }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                <div class="mt-3 flex flex-wrap justify-center gap-1">
                    @forelse ($user->roles as $role)
                        <span class="badge-primary">{{ $role->name }}</span>
                    @empty
                        <span class="badge-gray">Tanpa role</span>
                    @endforelse
                </div>
            </div>
            <dl class="mt-6 space-y-3 border-t border-gray-100 pt-5 text-xs dark:border-gray-700/70">
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Bergabung</dt>
                    <dd class="font-medium text-gray-700 dark:text-gray-200">{{ $user->created_at?->format('d M Y') }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Status email</dt>
                    <dd>
                        @if ($user->email_verified_at)
                            <span class="badge-success">Terverifikasi</span>
                        @else
                            <span class="badge-warning">Belum verifikasi</span>
                        @endif
                    </dd>
                </div>
            </dl>
        </div>

        <!-- Tab pengaturan -->
        <div class="card card-body lg:col-span-2">
            <x-tabs :active="$activeTab" :tabs="[
                'profil' => ['label' => 'Informasi Profil', 'icon' => 'user'],
                'keamanan' => ['label' => 'Keamanan', 'icon' => 'lock'],
                'hapus-akun' => ['label' => 'Hapus Akun', 'icon' => 'trash'],
            ]">
                <x-tab name="profil">
                    @include('profile.partials.update-profile-information-form')
                </x-tab>
                <x-tab name="keamanan">
                    @include('profile.partials.update-password-form')
                </x-tab>
                <x-tab name="hapus-akun">
                    @include('profile.partials.delete-user-form')
                </x-tab>
            </x-tabs>
        </div>
    </div>
@endsection
