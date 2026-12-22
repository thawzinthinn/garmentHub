@php($accountSuspended = isset($exception) && str_contains($exception->getMessage(), 'Your business account is suspended.'))
@extends($accountSuspended ? 'errors.suspended-layout' : 'layouts.public')

@section('title', $accountSuspended ? 'Account suspended' : 'Access denied')

@section('content')
@if ($accountSuspended)
    <section class="mx-auto flex min-h-screen max-w-lg items-center px-5 py-10">
        <div class="w-full rounded-xl border border-slate-200 bg-white p-7 shadow-sm sm:p-8">
            <div class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-rose-50 text-rose-600">
                    <x-icon name="shield" class="h-5 w-5" />
                </span>
                <span class="rounded bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700">Account suspended</span>
            </div>

            <h1 class="mt-6 text-xl font-semibold tracking-tight text-slate-900">Your account is suspended</h1>
            <p class="mt-3 text-sm leading-6 text-slate-500">
                Your account has been suspended by the administrator. You can no longer access your account or use GarmentHub services while this restriction is active.
            </p>

            <hr class="my-5 border-slate-100">

            <h2 class="text-sm font-medium text-slate-900">Think this is a mistake?</h2>
            <p class="mt-1 text-sm leading-6 text-slate-500">Contact our support team to request a review of your account.</p>
            <a href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=thawzinthinn046@gmail.com" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-700">
                <x-icon name="mail" class="h-4 w-4" />
                thawzinthinn046@gmail.com
            </a>

            <form method="POST" action="{{ route('logout') }}" class="mt-6">
                @csrf
                <button type="submit" class="flex w-full items-center justify-center rounded-lg bg-slate-900 px-4 py-3 text-sm font-medium text-white hover:bg-slate-800">
                    Sign out
                </button>
            </form>
            <a href="{{ route('home') }}" class="mt-2 flex w-full items-center justify-center rounded-lg border border-slate-200 px-4 py-3 text-sm font-medium text-slate-600 hover:bg-slate-50">
                Go back
            </a>

            <div class="mt-6 border-t border-slate-100 pt-5 text-center text-xs text-slate-400">© {{ date('Y') }} GarmentHub</div>
        </div>
    </section>
@else
<section class="mx-auto flex min-h-[62vh] max-w-xl items-center px-4 py-16 text-center sm:px-6">
    <div class="w-full">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-50 text-rose-600">
            <x-icon name="shield" class="h-7 w-7" />
        </span>
        <p class="mt-6 text-xs font-semibold uppercase tracking-[0.18em] text-rose-600">403 - Access denied</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">You do not have permission</h1>
        <p class="mx-auto mt-3 max-w-md text-sm leading-6 text-slate-500">
            This page requires a role or permission that is not assigned to your account.
        </p>
        <div class="mt-7 flex justify-center gap-3">
            <a href="{{ route('home') }}" class="btn-secondary">Back to home</a>
            @auth
                @can('access-admin-dashboard')
                    <a href="{{ route('dashboard') }}" class="btn-primary">Open workspace</a>
                @endcan
            @endauth
        </div>
    </div>
</section>
@endif
@endsection
