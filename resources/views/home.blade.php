@extends('layouts.app')

@section('content')

{{-- ════════════════════════════════════════
     HERO
════════════════════════════════════════ --}}
<section id="hero" class="relative min-h-screen flex items-center justify-center overflow-hidden pt-16">

    {{-- Background grid --}}
    <div class="absolute inset-0 bg-[linear-gradient(rgba(99,102,241,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(99,102,241,0.03)_1px,transparent_1px)] bg-[size:64px_64px]"></div>

    {{-- Radial glow --}}
    <div class="absolute top-1/3 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-indigo-500/8 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative max-w-6xl mx-auto px-6 py-24 grid md:grid-cols-2 gap-12 items-center">

        {{-- Left: text --}}
        <div class="space-y-6">
            {{-- Terminal-style label --}}
            <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-indigo-500/10 border border-indigo-500/20 rounded-full">
                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                <span class="font-mono text-xs text-indigo-300">Available for work</span>
            </div>

            <h1 class="font-display font-semibold text-white leading-tight">
                <span class="block text-4xl sm:text-5xl lg:text-6xl">Hi, I'm</span>
                <span class="block text-4xl sm:text-5xl lg:text-6xl gradient-text">{{ $name }}</span>
            </h1>

            {{-- Typewriter --}}
            <p class="font-mono text-xl text-slate-400">
                &gt;&nbsp;<span id="hero-typewriter" class="text-indigo-300"></span><span class="terminal-cursor"></span>
            </p>

            <p class="text-slate-400 text-lg leading-relaxed max-w-md text-balance">
                {{ $tagline }}
            </p>

            <div class="flex flex-wrap gap-3 pt-2">
                <a href="#work"    class="btn-primary">View My Work</a>
                <a href="#contact" class="btn-outline">Get in Touch</a>
            </div>
        </div>

        {{-- Right: terminal card --}}
        <div class="hidden md:block">
            <div class="gradient-border rounded-xl p-0.5 shadow-2xl shadow-navy-950/60">
                <div class="bg-navy-800 rounded-xl overflow-hidden">
                    {{-- Terminal titlebar --}}
                    <div class="flex items-center gap-2 px-4 py-3 bg-navy-950/60 border-b border-white/5">
                        <span class="w-3 h-3 rounded-full bg-red-500/80"></span>
                        <span class="w-3 h-3 rounded-full bg-yellow-500/80"></span>
                        <span class="w-3 h-3 rounded-full bg-green-500/80"></span>
                        <span class="ml-3 font-mono text-xs text-slate-500">about.json</span>
                    </div>
                    {{-- Terminal body --}}
                    <pre class="font-mono text-sm p-6 leading-relaxed overflow-x-auto"><code><span class="text-slate-500">{</span>
  <span class="text-indigo-400">"name"</span><span class="text-slate-400">:</span> <span class="text-green-400">"{{ $name }}"</span><span class="text-slate-500">,</span>
  <span class="text-indigo-400">"role"</span><span class="text-slate-400">:</span> <span class="text-green-400">"{{ $role }}"</span><span class="text-slate-500">,</span>
  <span class="text-indigo-400">"location"</span><span class="text-slate-400">:</span> <span class="text-green-400">"{{ $location }}"</span><span class="text-slate-500">,</span>
  <span class="text-indigo-400">"experience"</span><span class="text-slate-400">:</span> <span class="text-amber-400">{{ $yearsExp }}</span><span class="text-slate-500">,</span>
  <span class="text-indigo-400">"openToWork"</span><span class="text-slate-400">:</span> <span class="text-cyan-400">true</span><span class="text-slate-500">,</span>
  <span class="text-indigo-400">"stack"</span><span class="text-slate-400">:</span> <span class="text-slate-500">[</span>
    <span class="text-green-400">"Laravel"</span><span class="text-slate-500">,</span> <span class="text-green-400">"Vue.js"</span><span class="text-slate-500">,</span>
    <span class="text-green-400">"Tailwind"</span><span class="text-slate-500">,</span> <span class="text-green-400">"MySQL"</span>
  <span class="text-slate-500">]</span>
<span class="text-slate-500">}</span></code></pre>
                </div>
            </div>
        </div>

    </div>

    {{-- Scroll hint --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-1 text-slate-600 animate-bounce">
        <span class="font-mono text-xs">scroll</span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </div>
</section>


{{-- ════════════════════════════════════════
     ABOUT
════════════════════════════════════════ --}}
<section id="about" class="py-24">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid md:grid-cols-5 gap-16 items-start">

            {{-- Photo column --}}
            <div class="md:col-span-2 flex justify-center" data-animate>
                <div class="relative">
                    <div class="w-64 h-64 rounded-2xl overflow-hidden gradient-border">
                        <img src="{{ $photo ?? 'https://placehold.co/400x400/1E293B/818CF8?text=YN' }}"
                             alt="{{ $name }}"
                             class="w-full h-full object-cover">
                    </div>
                    {{-- Floating badge --}}
                    <div class="absolute -bottom-4 -right-4 bg-indigo-500 text-white px-4 py-2 rounded-lg font-display text-sm font-medium shadow-lg">
                        {{ $yearsExp }}+ Years Exp.
                    </div>
                </div>
            </div>

            {{-- Bio column --}}
            <div class="md:col-span-3 space-y-6" data-animate>
                <div>
                    <span class="section-eyebrow">// about me</span>
                    <h2 class="section-title text-3xl sm:text-4xl">Crafting digital experiences<br>with purpose</h2>
                </div>

                @foreach($about as $paragraph)
                    <p class="text-slate-400 leading-relaxed">{{ $paragraph }}</p>
                @endforeach

                {{-- Stats row --}}
                <div class="grid grid-cols-3 gap-4 pt-4">
                    @foreach($stats as $stat)
                    <div class="text-center p-4 bg-navy-800 rounded-xl border border-navy-700">
                        <div class="font-display font-semibold text-2xl text-indigo-400">{{ $stat['value'] }}</div>
                        <div class="text-slate-500 text-xs mt-1 font-mono">{{ $stat['label'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════
     SKILLS
════════════════════════════════════════ --}}
<section id="skills" class="py-24 bg-navy-950/40">
    <div class="max-w-6xl mx-auto px-6">

        <div class="text-center mb-14" data-animate>
            <span class="section-eyebrow">// tech stack</span>
            <h2 class="section-title text-3xl sm:text-4xl">Tools of the trade</h2>
        </div>

        <div class="space-y-10">
            @foreach($skills as $category => $items)
            <div data-animate>
                <h3 class="font-mono text-sm text-slate-500 uppercase tracking-widest mb-4">{{ $category }}</h3>
                <div class="flex flex-wrap gap-3">
                    @foreach($items as $skill)
                    <span class="skill-badge">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════
     WORK / PROJECTS
════════════════════════════════════════ --}}
<section id="work" class="py-24">
    <div class="max-w-6xl mx-auto px-6">

        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6 mb-14" data-animate>
            <div>
                <span class="section-eyebrow">// portfolio</span>
                <h2 class="section-title text-3xl sm:text-4xl">Selected work</h2>
            </div>

            {{-- Filter tabs --}}
            <div class="flex flex-wrap gap-2">
                <button data-filter="all"
                        class="px-4 py-1.5 rounded-lg text-xs font-mono bg-indigo-500 text-white transition-all">
                    All
                </button>
                @foreach($projectCategories as $cat)
                <button data-filter="{{ Str::slug($cat) }}"
                        class="px-4 py-1.5 rounded-lg text-xs font-mono text-slate-400 hover:text-white bg-navy-800 hover:bg-navy-700 transition-all">
                    {{ $cat }}
                </button>
                @endforeach
            </div>
        </div>

        {{-- Projects grid --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $project)
            <article class="card group relative" data-category="{{ Str::slug($project['category']) }}" data-animate>

                {{-- Thumbnail --}}
                <div class="relative overflow-hidden aspect-video bg-navy-700">
                    <img src="{{ $project['image'] ?? 'https://placehold.co/640x360/263348/6366F1?text=' . urlencode($project['title']) }}"
                         alt="{{ $project['title'] }}"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                         loading="lazy">

                    {{-- Hover overlay with links --}}
                    <div class="project-overlay flex items-end justify-between p-4">
                        <span class="font-mono text-xs text-indigo-300 bg-navy-950/60 px-2 py-1 rounded">
                            {{ $project['category'] }}
                        </span>
                        <div class="flex gap-2">
                            @if(!empty($project['demo']))
                            <a href="{{ $project['demo'] }}" target="_blank" rel="noopener"
                               class="p-2 bg-white/10 hover:bg-indigo-500 rounded-lg backdrop-blur-sm transition-colors"
                               aria-label="Live demo">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                            @endif
                            @if(!empty($project['repo']))
                            <a href="{{ $project['repo'] }}" target="_blank" rel="noopener"
                               class="p-2 bg-white/10 hover:bg-indigo-500 rounded-lg backdrop-blur-sm transition-colors"
                               aria-label="View source">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/>
                                </svg>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Card body --}}
                <div class="p-5 space-y-3">
                    <h3 class="font-display font-semibold text-white text-lg group-hover:text-indigo-400 transition-colors">
                        {{ $project['title'] }}
                    </h3>
                    <p class="text-slate-400 text-sm leading-relaxed">{{ $project['description'] }}</p>

                    {{-- Tech tags --}}
                    <div class="flex flex-wrap gap-1.5 pt-1">
                        @foreach($project['stack'] as $tech)
                        <span class="px-2 py-0.5 bg-indigo-500/10 text-indigo-400 text-xs font-mono rounded">
                            {{ $tech }}
                        </span>
                        @endforeach
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        {{-- More work CTA --}}
        <div class="mt-12 text-center" data-animate>
            <a href="{{ config('portfolio.social.github', '#') }}" target="_blank" rel="noopener" class="btn-outline">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                          d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/>
                </svg>
                See all projects on GitHub
            </a>
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════
     EXPERIENCE TIMELINE
════════════════════════════════════════ --}}
<section id="experience" class="py-24 bg-navy-950/40">
    <div class="max-w-6xl mx-auto px-6">

        <div class="text-center mb-14" data-animate>
            <span class="section-eyebrow">// career</span>
            <h2 class="section-title text-3xl sm:text-4xl">Experience &amp; Education</h2>
        </div>

        <div class="max-w-3xl mx-auto relative">
            {{-- Vertical line --}}
            <div class="absolute left-4 top-0 bottom-0 w-px bg-navy-700"></div>

            <div class="space-y-10">
                @foreach($experience as $item)
                <div class="relative pl-12" data-animate>
                    {{-- Timeline dot --}}
                    <div class="absolute left-0 top-1 w-9 h-9 rounded-full bg-navy-800 border-2 border-indigo-500 flex items-center justify-center">
                        @if($item['type'] === 'work')
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        @else
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                        </svg>
                        @endif
                    </div>

                    <div class="card p-6">
                        <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                            <div>
                                <h3 class="font-display font-semibold text-white">{{ $item['title'] }}</h3>
                                <p class="text-indigo-400 text-sm font-medium">{{ $item['company'] }}</p>
                            </div>
                            <span class="font-mono text-xs text-slate-500 bg-navy-700 px-2 py-1 rounded whitespace-nowrap">
                                {{ $item['period'] }}
                            </span>
                        </div>
                        <p class="text-slate-400 text-sm leading-relaxed">{{ $item['description'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════
     CONTACT
════════════════════════════════════════ --}}
<section id="contact" class="py-24">
    <div class="max-w-6xl mx-auto px-6">
        <div class="max-w-2xl mx-auto">

            <div class="text-center mb-12" data-animate>
                <span class="section-eyebrow">// contact</span>
                <h2 class="section-title text-3xl sm:text-4xl">Let's build something together</h2>
                <p class="text-slate-400 mt-4 leading-relaxed">
                    Have a project in mind or just want to say hello?
                    Drop me a message and I'll get back to you within 24 hours.
                </p>
            </div>

            <form id="contact-form"
                  action="{{ route('contact.send') }}"
                  method="POST"
                  class="card p-8 space-y-5"
                  data-animate>

                @csrf

                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="block font-mono text-xs text-slate-400 mb-2 uppercase tracking-wider">Name</label>
                        <input type="text" id="name" name="name" required
                               placeholder="Your name"
                               class="form-input">
                    </div>
                    <div>
                        <label for="email" class="block font-mono text-xs text-slate-400 mb-2 uppercase tracking-wider">Email</label>
                        <input type="email" id="email" name="email" required
                               placeholder="you@example.com"
                               class="form-input">
                    </div>
                </div>

                <div>
                    <label for="subject" class="block font-mono text-xs text-slate-400 mb-2 uppercase tracking-wider">Subject</label>
                    <input type="text" id="subject" name="subject"
                           placeholder="What's this about?"
                           class="form-input">
                </div>

                <div>
                    <label for="message" class="block font-mono text-xs text-slate-400 mb-2 uppercase tracking-wider">Message</label>
                    <textarea id="message" name="message" rows="5" required
                              placeholder="Tell me about your project…"
                              class="form-input resize-none"></textarea>
                </div>

                <button type="submit"
                        class="btn-primary w-full justify-center py-3.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Send Message
                </button>

                <p id="form-status" class="mt-2 text-sm text-center hidden"></p>
            </form>

            {{-- Direct contact links --}}
            <div class="mt-8 flex flex-wrap justify-center gap-6" data-animate>
                @if(config('portfolio.social.email'))
                <a href="mailto:{{ config('portfolio.social.email') }}"
                   class="flex items-center gap-2 text-slate-400 hover:text-indigo-400 transition-colors text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    {{ config('portfolio.social.email') }}
                </a>
                @endif
                @if(config('portfolio.social.linkedin'))
                <a href="{{ config('portfolio.social.linkedin') }}" target="_blank" rel="noopener"
                   class="flex items-center gap-2 text-slate-400 hover:text-indigo-400 transition-colors text-sm">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                    </svg>
                    LinkedIn
                </a>
                @endif
            </div>

        </div>
    </div>
</section>

@endsection
