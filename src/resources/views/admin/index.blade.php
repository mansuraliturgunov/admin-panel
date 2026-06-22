@extends('components.layout')
@section('content')
    @include('components.sections.dashboard')
    @include('components.sections.monthly')
    @include('components.sections.charts')
    @include('components.sections.projects')
@endsection