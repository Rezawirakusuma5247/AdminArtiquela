@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $hour = now()->hour;
        $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
        $colors = [
            'blue' => 'bg-primary-50 text-primary-600 dark:bg-primary-500/15 dark:text-primary-300',
            'emerald' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-300',
            'violet' => 'bg-violet-50 text-violet-600 dark:bg-violet-500/15 dark:text-violet-300',
            'amber' => 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-amber-300',
        ];
    @endphp

    <!-- Sambutan -->
    <div class="card relative overflow-hidden">
        <div class="absolute -right-12 -top-12 h-48 w-48 rounded-full bg-primary-500/10 blur-2xl"></div>
        <div class="card-body relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-primary-600 dark:text-primary-400">{{ $greeting }},</p>
                <h2 class="mt-1 text-2xl font-bold text-gray-800 dark:text-gray-100">{{ $user->name }}</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Kamu login sebagai
                    @forelse ($user->getRoleNames() as $roleName)
                        <span class="badge-primary">{{ $roleName }}</span>
                    @empty
                        <span class="badge-gray">Tanpa role</span>
                    @endforelse
                </p>
            </div>
            <span class="badge-success self-start sm:self-center">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Online
            </span>
        </div>
    </div>

    <!-- Statistik -->
    @if ($stats->isNotEmpty())
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($stats as $stat)
                <a href="{{ route($stat['route']) }}" class="card card-body group flex items-center gap-4 transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $colors[$stat['color']] }}">
                        <x-icon :name="$stat['icon']" class="h-6 w-6" />
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ $stat['label'] }}</p>
                        <p class="mt-1 text-2xl font-bold text-gray-800 dark:text-gray-100">{{ number_format($stat['value'], 0, ',', '.') }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        <!-- User terbaru -->
        @can('user.view')
            <div class="card lg:col-span-2">
                <div class="card-header">
                    <div>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-gray-100">User Terbaru</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">5 akun yang paling baru dibuat</p>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-primary-600 hover:underline dark:text-primary-400">Lihat semua</a>
                </div>
                <ul class="divide-y divide-gray-100 dark:divide-gray-700/70">
                    @forelse ($recentUsers as $recent)
                        <li class="flex items-center gap-3 px-5 py-3 sm:px-6">
                            <span class="avatar">{{ $recent->initials }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $recent->name }}</p>
                                <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ $recent->email }}</p>
                            </div>
                            <div class="hidden flex-wrap justify-end gap-1 sm:flex">
                                @foreach ($recent->roles as $role)
                                    <span class="badge-primary">{{ $role->name }}</span>
                                @endforeach
                            </div>
                            <span class="shrink-0 text-xs text-gray-400" title="{{ $recent->created_at?->format('d M Y H:i') }}">{{ $recent->created_at?->diffForHumans() }}</span>
                        </li>
                    @empty
                        <li><x-empty-state icon="users" title="Belum ada user" /></li>
                    @endforelse
                </ul>
            </div>
        @endcan

        <!-- Akses saya + pintasan -->
        <div class="space-y-6 @cannot('user.view') lg:col-span-3 @endcannot">
            <div class="card card-body">
                <h3 class="text-sm font-bold text-gray-800 dark:text-gray-100">Akses Saya</h3>
                @if ($myPermissions === null)
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Sebagai <span class="font-semibold">Super Admin</span>, kamu memiliki semua akses.</p>
                @elseif ($myPermissions->isEmpty())
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Kamu belum memiliki permission apa pun. Hubungi administrator.</p>
                @else
                    <div class="mt-3 flex flex-wrap gap-1.5">
                        @foreach ($myPermissions as $permission)
                            <span class="badge-gray font-mono">{{ $permission }}</span>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="card card-body">
                <h3 class="text-sm font-bold text-gray-800 dark:text-gray-100">Pintasan</h3>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    @can('user.create')
                        <a href="{{ route('admin.users.create') }}" class="btn-secondary justify-start"><x-icon name="user-plus" class="h-4 w-4" /> Tambah User</a>
                    @endcan
                    @can('role.create')
                        <a href="{{ route('admin.roles.create') }}" class="btn-secondary justify-start"><x-icon name="badge" class="h-4 w-4" /> Tambah Role</a>
                    @endcan
                    @can('permission.view')
                        <a href="{{ route('admin.permissions.index') }}" class="btn-secondary justify-start"><x-icon name="shield" class="h-4 w-4" /> Permission</a>
                    @endcan
                    <a href="{{ route('profile.edit') }}" class="btn-secondary justify-start"><x-icon name="user" class="h-4 w-4" /> Profil Saya</a>
                </div>
            </div>
        </div>
    </div>
@endsection
