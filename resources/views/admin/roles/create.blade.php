@extends('layouts.app')

@section('title', 'Tambah Role')

@section('content')
    <x-page-header title="Tambah Role" description="Buat role baru dan pilih permission-nya." :back="route('admin.roles.index')" />

    <form method="POST" action="{{ route('admin.roles.store') }}" data-tab-close-on-success>
        @csrf
        @include('admin.roles._form', ['role' => null])
    </form>
@endsection
