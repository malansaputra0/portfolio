@extends('layouts.app')

@section('content')
<section class="min-h-screen flex items-center justify-center px-6 pt-16">
    <div class="text-center space-y-6 max-w-md">

        <div class="relative inline-block">
            <p class="font-display font-semibold text-[120px] leading-none text-navy-800 select-none">500</p>
            <p class="font-display font-semibold text-[120px] leading-none text-red-500/20 absolute inset-0 select-none" style="clip-path: inset(0 0 60% 0);">500</p>
        </div>

        <div class="space-y-3">
            <h1 class="font-display font-semibold text-white text-2xl">Server error</h1>
            <p class="text-slate-400 leading-relaxed">
                Something went wrong on the server.<br>
                I've been notified and will fix it shortly.
            </p>
        </div>

        <a href="{{ url('/') }}" class="btn-primary inline-flex">← Back home</a>

        <p class="font-mono text-xs text-slate-600 pt-4">
            Error 500 &mdash; Internal Server Error
        </p>
    </div>
</section>
@endsection
