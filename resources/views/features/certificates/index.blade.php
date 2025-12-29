@extends('layouts.app')

@section('header')
    @if (Auth::user()->role === 'admin')
        @include('components.admin.header')
    @else
        @include('components.user.header')
    @endif
@endsection


@section('content')
    @if ($page == 'overview')
        @include('features.certificates.overview')
    @elseif($page == 'add')
        @include('features.certificates.form')
    @elseif($page == 'edit')
        @include('features.certificates.edit')
    @elseif($page == 'detail')
        @include('features.certificates.detail')
    @endif
@endsection
