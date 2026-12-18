@extends('layouts.app')
@section('title', 'Edit Payment Account')
@section('content')
    <div class="min-h-[calc(100vh-4.5rem)] bg-[#f1f2f4] p-4 sm:p-6 lg:p-8">
      <div class="mx-auto max-w-5xl space-y-6">
        <header>
            <a href="{{ route('supplier.payment_profiles.show', ['roleSlug' => $roleSlug, 'profile' => $profile->id]) }}" class="text-sm font-semibold text-[#005BFF] hover:text-[#004FE0]">← Payment account details</a>
            <h1 class="mt-3 text-2xl font-bold text-slate-900">Edit payment account</h1>
        </header>
        @include('supplier.payment_profiles.form')
      </div>
    </div>
@endsection
