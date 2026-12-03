@extends('layouts.app')

@section('title', 'Edit Role: '.$role->name)

@section('content')
    <x-page-header title="Edit Role" :description="'Atur permission untuk role '.$role->name.'.'" :back="route('admin.roles.index')" />

    <form method="POST" action="{{ route('admin.roles.update', $role) }}" data-tab-close-on-success>
        @csrf
        @method('PUT')
        @include('admin.roles._form', ['role' => $role])
    </form>
@endsection
