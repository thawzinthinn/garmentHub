@extends('layouts.app')

@section('title', __('Reports & Analytics'))
@section('description', __('Track platform growth and monthly platform activity.'))

@section('content')
    @include('platform_admin.partials.reports-analytics')
@endsection