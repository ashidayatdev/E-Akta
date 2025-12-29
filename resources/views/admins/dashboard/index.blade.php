@extends('layouts.app')

@section('header')
    @include('components.admin.header')
@endsection

@section('content')
    @include('admins.dashboard.overview')
@endsection

