@extends('layouts.guest')

@section('title', 'Lupa Password - E-Akta')

@section('content')
    @include('auth.forgot.steps.' . $step)
@endsection

@section('illustration')
    @include('auth.forgot.illustration')
@endsection

@push('styles')
    @vite('resources/css/auth/forgot.css')
@endpush