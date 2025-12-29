@extends('layouts.guest')

@section('title', 'Registrasi - Brojol Aja Klalen')

@section('content')
    @include('auth.register.steps.' . $step)
@endsection

@section('illustration')
    @include('auth.register.illustration')
@endsection

@push('styles')
    @vite('resources/css/auth/register.css')
@endpush

@push('scripts')
    @vite('resources/js/auth/register.js')
@endpush