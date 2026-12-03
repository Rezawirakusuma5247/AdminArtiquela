@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
    <x-page-header title="Tambah User" description="Buat akun baru dan atur hak aksesnya." :back="route('admin.users.index')" />

    <form method="POST" action="{{ route('admin.users.store') }}" data-tab-close-on-success>
        @csrf
        @include('admin.users._form', ['user' => null])
    </form>
@endsection
