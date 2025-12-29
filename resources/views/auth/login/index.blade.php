@extends('layouts.guest')

@section('title', 'Login - Brojol Aja Klalen')

@section('content')
    @include('auth.login.form')
@endsection

@section('illustration')
    @include('auth.login.illustration')
@endsection

@push('styles')
    @vite('resources/css/auth/login.css')
@endpush

@push('scripts')
    @vite('resources/js/auth/login.js')
@endpush

