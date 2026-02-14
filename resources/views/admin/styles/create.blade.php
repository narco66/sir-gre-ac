@extends('layouts.admin')

@section('title', 'Nouveau style SIG')
@section('header', 'Creer un style SLD')

@section('content')
    <form action="{{ route('admin.styles.store') }}" method="POST" class="bg-white rounded-lg shadow p-6">
        @csrf
        @include('admin.styles._form')
    </form>
@endsection
