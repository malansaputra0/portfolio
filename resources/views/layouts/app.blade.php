<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $description ?? 'Personal portfolio website — showcasing my work, skills, and experience.' }}">
    <meta property="og:title" content="{{ $title ?? config('app.name') }}">
    <meta property="og:description" content="{{ $description ?? 'Personal portfolio website.' }}">

    <title>{{ isset($title) ? $title . ' — ' . config('app.name') : config('app.name') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">

    <!-- Fonts are loaded via app.css (@import) -->

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-navy-900 text-slate-200 font-body">

    {{-- ── Navigation ── --}}
    <header id="main-nav" class="fixed top-0 inset-x-0 z-50 bg-transparent backdrop-blur-sm border-b border-white/5 transition-all duration-300">
        <div class="max-w-6xl mx-auto px-6">
            <div class="flex items-center justify-between h-16">

                {{-- Logo --}}
                <a href="{{ url('/') }}" class="font-display font-semibold text-white text-lg tracking-tight group">
                    <span class="text-indigo-400 font-mono">&lt;</span>
                    {{ config('portfolio.name', 'Your Name') }}
                    <span class="text-indigo-400 font-mono">/&gt;</span>
                </a>

                {{-- Desktop nav --}}
                <nav class="hidden md:flex items-center gap-8">
                    <a href="#about"    class="nav-link">About</a>
                    <a href="#skills"   class="nav-link">Skills</a>
                    <a href="#work"     class="nav-link">Work</a>
                    <a href="#contact"  class="nav-link">Contact</a>
                </nav>

                <div class="hidden md:flex items-center gap-3">
                    <a href="{{ config('portfolio.resume_url', '#') }}"
                       target="_blank" rel="noopener"
                       class="btn-outline text-xs py-2 px-4">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Resume
                    </a>
                </div>

                {{-- Mobile hamburger --}}
                <button id="mobile-menu-toggle"
                        aria-label="Toggle menu"
                        aria-expanded="false"
                        class="md:hidden p-2 rounded-md text-slate-400 hover:text-white hover:bg-navy-800 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile menu --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-white/5 bg-navy-900/98 backdrop-blur-sm">
            <nav class="max-w-6xl mx-auto px-6 py-4 flex flex-col gap-4">
                <a href="#about"   class="nav-link text-base">About</a>
                <a href="#skills"  class="nav-link text-base">Skills</a>
                <a href="#work"    class="nav-link text-base">Work</a>
                <a href="#contact" class="nav-link text-base">Contact</a>
                <a href="{{ config('portfolio.resume_url', '#') }}"
                   target="_blank" rel="noopener"
                   class="btn-outline self-start text-xs py-2 px-4 mt-1">
                    Resume
                </a>
            </nav>
        </div>
    </header>

    {{-- ── Main content ── --}}
    <main>
        @yield('content')
    </main>

    {{-- ── Footer ── --}}
    <footer class="border-t border-navy-800 py-10 mt-20">
        <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="font-mono text-xs text-slate-500">
                © {{ date('Y') }} {{ config('portfolio.name', 'Your Name') }} — Built with Laravel + Tailwind
            </p>
            <div class="flex items-center gap-5">
                @foreach(config('portfolio.social', []) as $platform => $url)
                    <a href="{{ $url }}"
                       target="_blank" rel="noopener"
                       aria-label="{{ $platform }}"
                       class="text-slate-500 hover:text-indigo-400 transition-colors duration-200">
                        @include('partials.social-icon', ['platform' => $platform])
                    </a>
                @endforeach
            </div>
        </div>
    </footer>

</body>
</html>
