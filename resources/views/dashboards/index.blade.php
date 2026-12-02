@extends('layouts.app')

@php
    $user = auth()->user();
    $showBusinessOverview = $user->can('view reports');
    $showProductionOverview = ! $showBusinessOverview && $user->can('view production tasks');
@endphp

@section('title', $showProductionOverview ? __('Production Dashboard') : __('Business Dashboard'))
@section('description', $showProductionOverview
    ? __('Your production overview for today.')
    : __('An overview of procurement, inventory, sales and production.'))

@section('content')
    @if ($showBusinessOverview)
        @include('dashboards.partials.business-owner')
    @elseif ($showProductionOverview)
        @include('dashboards.partials.employer')
    @else
        @include('dashboards.partials.generic')
    @endif
@endsection
