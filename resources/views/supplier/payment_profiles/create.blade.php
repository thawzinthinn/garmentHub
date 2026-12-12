@extends('layouts.app')
@section('title', 'Create Payment Account')
@section('content')
    <div class="mx-auto max-w-5xl space-y-6">
        <header>
            <a href="{{ route('supplier.payment_profiles.index', ['roleSlug' => $roleSlug]) }}" class="text-sm font-semibold text-violet-700">← Payment Profile</a>
            <h1 class="mt-3 text-2xl font-bold text-slate-900">Create Payment Account</h1>
        </header>
        @include('supplier.payment_profiles.form')
    </div>
@endsection
