@extends('layouts.app')

@section('title', 'Contact Messages')

@section('content')
    <main class="space-y-6">
        <header>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-700">Platform</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Contact Messages</h1>
            <p class="mt-1 text-sm text-slate-500">Messages sent through the GarmentHub landing page.</p>
        </header>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            @forelse ($inquiries as $inquiry)
                <article class="border-b border-slate-100 p-5 last:border-b-0 sm:p-6">
                    <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-start">
                        <div class="min-w-0">
                            <h2 class="font-semibold text-slate-900">{{ $inquiry->name }}</h2>
                            <a class="mt-1 inline-block text-sm text-blue-700 hover:underline" href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a>
                        </div>
                        <time class="shrink-0 text-xs text-slate-500" datetime="{{ $inquiry->created_at->toIso8601String() }}">
                            {{ $inquiry->created_at->timezone('Asia/Yangon')->format('M j, Y · g:i A') }}
                        </time>
                    </div>
                    <p class="mt-4 whitespace-pre-wrap break-words text-sm leading-6 text-slate-700">{{ $inquiry->message }}</p>
                </article>
            @empty
                <div class="px-6 py-16 text-center">
                    <x-icon name="mail" class="mx-auto h-8 w-8 text-slate-400" />
                    <h2 class="mt-3 text-sm font-semibold text-slate-900">No contact messages yet</h2>
                    <p class="mt-1 text-sm text-slate-500">Messages from the landing page will appear here.</p>
                </div>
            @endforelse
        </section>

        {{ $inquiries->links() }}
    </main>
@endsection
