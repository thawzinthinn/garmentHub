@extends('layouts.app')
@section('title', 'Create Payment Account')
@section('content')
    <div class="min-h-[calc(100vh-4.5rem)] bg-[#f1f2f4] p-4 sm:p-6 lg:p-8">
      <div class="mx-auto max-w-5xl space-y-6">
        <header>
            <a href="{{ route('supplier.payment_profiles.index', ['roleSlug' => $roleSlug]) }}" class="text-sm font-semibold text-[#005BFF] hover:text-[#004FE0]">← Payment accounts</a>
            <h1 class="mt-3 text-2xl font-bold text-slate-900">Create payment account</h1>
        </header>
        @include('supplier.payment_profiles.form')
      </div>
    </div>
@endsection
