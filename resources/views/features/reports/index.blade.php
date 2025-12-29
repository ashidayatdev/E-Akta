@extends('layouts.app')

@section('header')
    @if(auth()->user()->role === 'admin')
        @include('components.admin.header')
    @else
        @include('components.user.header')
    @endif
@endsection

@section('content')
    @if($page == 'overview')
        @include('features.reports.overview')
    @elseif($page == 'result')
        @include('features.reports.result')
    @endif
@endsection

