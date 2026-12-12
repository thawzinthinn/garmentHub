@extends('layouts.app')
@section('title', 'Edit Payment Account')
@section('content')
    <div class="mx-auto max-w-5xl space-y-6">
        <header>
            <a href="{{ route('supplier.payment_profiles.show', ['roleSlug' => $roleSlug, 'profile' => $profile->id]) }}" class="text-sm font-semibold text-violet-700">← Payment Profile Details</a>
            <h1 class="mt-3 text-2xl font-bold text-slate-900">Edit Payment Account</h1>
        </header>
        @include('supplier.payment_profiles.form')
    </div>
@endsection
