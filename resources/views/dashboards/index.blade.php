@extends('layouts.app')

@php
    $user = auth()->user();
    $showPlatformOverview = $user->can('manage system permissions');
    $showBusinessOverview = !$showPlatformOverview && $user->can('view reports');
    $showProductionOverview = !$showBusinessOverview && $user->can('view production tasks');
    $showSupplierOverview = !$showPlatformOverview && !$showBusinessOverview && !$showProductionOverview;
@endphp

@section('title',
    $showPlatformOverview
    ? __('Platform Dashboard')
    : ($showProductionOverview
    ? __('Production
    Dashboard')
    : __('Business Dashboard')))
@section('description',
    $showPlatformOverview
    ? __('Manage businesses, suppliers, marketplace activity, and platform
    reports.')
    : ($showProductionOverview
    ? __('Your production overview for today.')
    : __('An overview of procurement,
    inventory, sales and production.')))
@section('hidePageTitleAndDescription', ($showBusinessOverview || $showProductionOverview) ? 'true' : 'false')
@section('hidePageHeading', $showSupplierOverview ? 'true' : 'false')

@section('content')
    @if ($showPlatformOverview)
        @include('platform_admin.platform_admin_dashboard')
    @elseif ($showBusinessOverview)
        @include('business_owner.business_owner_overview')
    @elseif ($showProductionOverview)
        @include('employee.employee_dashboard')
    @else
        @include('supplier.supplier_dashboard')
    @endif
@endsection
