@extends('layouts.app')

@section('header')
    @include('components.user.header')
@endsection

@section('content')
    @include('users.dashboard.overview')
@endsection

