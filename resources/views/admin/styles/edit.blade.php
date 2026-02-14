@extends('layouts.admin')

@section('title', 'Modifier style SIG')
@section('header', 'Modifier un style SLD')

@section('content')
    <form action="{{ route('admin.styles.update', $style) }}" method="POST" class="bg-white rounded-lg shadow p-6">
        @csrf
        @method('PUT')
        @include('admin.styles._form')
    </form>
@endsection
