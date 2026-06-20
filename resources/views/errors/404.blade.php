@extends('layouts.app')

@section('content')
<section class="min-h-screen flex items-center justify-center px-6 pt-16">
    <div class="text-center space-y-6 max-w-md">

        {{-- Glitchy 404 --}}
        <div class="relative inline-block">
            <p class="font-display font-semibold text-[120px] leading-none text-navy-800 select-none">404</p>
            <p class="font-display font-semibold text-[120px] leading-none text-indigo-500/20 absolute inset-0 select-none" style="clip-path: inset(0 0 60% 0);">404</p>
        </div>

        <div class="space-y-3">
            <h1 class="font-display font-semibold text-white text-2xl">Page not found</h1>
            <p class="text-slate-400 leading-relaxed">
                Looks like this route doesn't exist — or maybe it never did.<br>
                Let's get you back on track.
            </p>
        </div>

        <div class="flex flex-wrap justify-center gap-3 pt-2">
            <a href="{{ url('/') }}" class="btn-primary">← Back home</a>
            <a href="#contact" onclick="window.location='/'" class="btn-outline">Contact me</a>
        </div>

        <p class="font-mono text-xs text-slate-600 pt-4">
            Error 404 &mdash; {{ request()->path() }}
        </p>
    </div>
</section>
@endsection
