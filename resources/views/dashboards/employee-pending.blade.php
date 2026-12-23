@extends('layouts.app')

@php($employeeAccessRemoved = ($employeeApprovalStatus ?? 'pending') === 'removed')
@php($employeeRequestRejected = ($employeeApprovalStatus ?? 'pending') === 'rejected')
@php($employeeRequestMissing = ($employeeApprovalStatus ?? 'pending') === 'not_requested')

@section('title', $employeeAccessRemoved ? __('Business access removed') : ($employeeRequestRejected ? __('Join request not approved') : __('Employee Dashboard')))
@section('description', $employeeAccessRemoved ? __('Your access to this business was removed.') : ($employeeRequestRejected ? __('Your employee join request was not approved.') : __('Your employee dashboard will be available after approval.')))

@section('content')
    <main class="flex min-h-[60vh] items-center justify-center px-4 py-12">
        <section class="w-full max-w-xl rounded-2xl border border-slate-200 bg-white px-6 py-10 text-center shadow-sm sm:px-10">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full {{ ($employeeRequestRejected || $employeeAccessRemoved) ? 'bg-rose-50 text-rose-700' : 'bg-blue-50 text-blue-700' }}">
                @if ($employeeRequestRejected || $employeeAccessRemoved)
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="m9 9 6 6m0-6-6 6" stroke-linecap="round"></path>
                    </svg>
                @else
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 7v5l3 2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                @endif
            </div>
            <h1 class="mt-5 text-xl font-bold text-slate-900">
                {{ $employeeAccessRemoved ? __('Your business access was removed') : ($employeeRequestRejected ? __('Your join request was not approved') : ($employeeRequestMissing ? __('Choose a business owner to request access') : __('Waiting for business owner approval'))) }}
            </h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">
                {{ $employeeAccessRemoved
                    ? __('Sorry, the business owner removed your access. Your employee dashboard is no longer available. Contact the business owner for more information.')
                    : ($employeeRequestRejected
                    ? __('Sorry, the business owner did not approve your join request. Contact them for more information.')
                    : ($employeeRequestMissing
                        ? __('Select the business owner you want to work for. Your dashboard will be available after they approve your request.')
                        : __('Your employee dashboard will be available after the business owner approves your join request.'))) }}
            </p>

            @if (session('status'))
                <p class="mt-5 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </p>
            @endif

            @if ($errors->has('business_owner_id'))
                <p class="mt-5 rounded-lg bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    {{ $errors->first('business_owner_id') }}
                </p>
            @endif

            @if ($employeeRequestMissing || $employeeRequestRejected || $employeeAccessRemoved)
                <div class="mt-8 border-t border-slate-200 pt-6 text-left">
                    <h2 class="text-lg font-semibold text-slate-900">{{ __('Request to join another business') }}</h2>
                    <p class="mt-1 text-sm leading-6 text-slate-500">
                        {{ __('Choose another business owner to send a new join request.') }}
                    </p>

                    @forelse (($employeeAvailableBusinessOwners ?? []) as $businessOwner)
                        <div class="mt-4 flex flex-col gap-4 rounded-xl border border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $businessOwner['owner_name'] ?: __('Business owner') }}</p>
                                <p class="mt-1 text-sm text-slate-600">
                                    {{ $businessOwner['business_name'] ?: __('Business owner account') }}
                                </p>
                            </div>
                            <form method="POST" action="{{ route('employee.join-requests.store') }}">
                                @csrf
                                <input type="hidden" name="business_owner_id" value="{{ $businessOwner['id'] }}">
                                <button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 sm:w-auto">
                                    {{ __('Request to join') }}
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="mt-4 rounded-lg bg-slate-50 px-4 py-3 text-sm text-slate-600">
                            {{ __('There are no other business owner accounts available to request right now.') }}
                        </p>
                    @endforelse
                </div>
            @endif
        </section>
    </main>
@endsection
