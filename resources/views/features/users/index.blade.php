@extends('layouts.app')

@section('header')
    @if(auth()->user()->role === 'admin')
        @include('components.admin.header')
    @else
        @include('components.user.header')
    @endif
@endsection


@section('content')
    @if($page === 'overview')
        @include('features.users.overview')
    @elseif($page === 'detail')
        @include('features.users.detail')
    @elseif($page === 'edit')
        @include('features.users.edit')
    @elseif($page === 'add')
        @include('features.users.add')
    @endif
@endsection

