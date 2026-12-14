@extends('layouts.app')

@section('title', __('Employee Dashboard'))
@section('description', __('Your employee dashboard will be available after approval.'))

@section('content')
    <main class="flex min-h-[60vh] items-center justify-center px-4 py-12">
        <section class="w-full max-w-xl rounded-2xl border border-slate-200 bg-white px-6 py-10 text-center shadow-sm sm:px-10">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-violet-50 text-violet-700">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="M12 7v5l3 2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>
            <h1 class="mt-5 text-xl font-bold text-slate-900">{{ __('Waiting for business owner approval') }}</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">
                {{ __('Your employee dashboard will be available after the business owner approves your join request.') }}
            </p>
        </section>
    </main>
@endsection
