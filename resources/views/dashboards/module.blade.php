@extends('layouts.app')

@section('title', $moduleTitle)
@section('description', __('The menu and permission wiring are in place. Module screens can be added here.'))

@section('content')
    <div class="rounded-2xl border border-dashed border-violet-200 bg-white p-10 text-center shadow-sm">
        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-violet-100 text-violet-700">
            <x-icon name="layout-dashboard" class="h-6 w-6" />
        </span>
        <h2 class="mt-4 text-lg font-semibold text-slate-900">{{ $moduleTitle }}</h2>
        <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">
            {{ __('The menu and permission wiring are in place. Module screens can be added here.') }}
        </p>
        <a href="{{ route('role.dashboard') }}"
            class="mt-6 inline-flex items-center gap-2 rounded-full bg-violet-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-violet-800">
            {{ __('Back to dashboard') }}
        </a>
    </div>
@endsection
