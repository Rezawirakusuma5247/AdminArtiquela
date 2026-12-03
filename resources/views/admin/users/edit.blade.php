@extends('layouts.app')

@section('title', 'Edit: '.$user->name)

@section('content')
    <x-page-header title="Edit User" :description="'Perbarui data '.$user->name.'.'" :back="route('admin.users.index')" />

    <form method="POST" action="{{ route('admin.users.update', $user) }}" data-tab-close-on-success>
        @csrf
        @method('PUT')
        @include('admin.users._form', ['user' => $user])
    </form>
@endsection
