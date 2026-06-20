<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PortfolioController extends Controller
{
    /**
     * Display the portfolio homepage.
     */
    public function index()
    {
        $data = [
            // ── Hero ─────────────────────────────────────────
            'name'     => config('portfolio.name', 'Your Name'),
            'role'     => config('portfolio.role', 'Full-Stack Developer'),
            'location' => config('portfolio.location', 'Remote'),
            'yearsExp' => config('portfolio.years_experience', 3),
            'tagline'  => config('portfolio.tagline', 'I build elegant, performant web applications that solve real problems.'),

            // ── About ────────────────────────────────────────
            'photo'  => config('portfolio.photo'),
            'about'  => config('portfolio.about', [
                'I\'m a full-stack developer with a passion for building clean, user-focused web applications. I thrive at the intersection of design and engineering — writing code that\'s both readable and reliable.',
                'When I\'m not coding, you\'ll find me exploring open source projects, writing about web development, or experimenting with new frameworks and tools.',
            ]),
            'stats' => config('portfolio.stats', [
                ['value' => '20+',  'label' => 'Projects Shipped'],
                ['value' => '3+',   'label' => 'Years Experience'],
                ['value' => '100%', 'label' => 'Client Satisfaction'],
            ]),

            // ── Skills ───────────────────────────────────────
            'skills' => config('portfolio.skills', [
                'Frontend'  => ['HTML5', 'CSS3', 'JavaScript', 'Vue.js', 'Tailwind CSS', 'Alpine.js'],
                'Backend'   => ['PHP 8.3', 'Laravel 11', 'REST APIs', 'MySQL', 'PostgreSQL', 'Redis'],
                'Tooling'   => ['Vite', 'Git', 'Composer', 'npm', 'Docker', 'Linux'],
                'Platforms' => ['Vercel', 'AWS', 'Forge', 'GitHub Actions', 'Cloudflare'],
            ]),

            // ── Projects ─────────────────────────────────────
            'projectCategories' => ['Web App', 'API', 'UI/UX'],
            'projects' => config('portfolio.projects', $this->defaultProjects()),

            // ── Experience ───────────────────────────────────
            'experience' => config('portfolio.experience', $this->defaultExperience()),
        ];

        return view('home', $data);
    }

    /**
     * Handle contact form submission.
     */
    public function contact(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:200'],
            'subject' => ['nullable', 'string', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        // ── Option A: Send via Laravel Mail ──────────────────
        // Mail::to(config('portfolio.email'))->send(new ContactMail($validated));

        // ── Option B: Store to DB (uncomment + create migration) ──
        // ContactMessage::create($validated);

        // ── For now: log the message ─────────────────────────
        \Log::info('Portfolio contact form submission', $validated);

        return response()->json([
            'success' => true,
            'message' => "Thanks {$validated['name']}! I'll be in touch soon.",
        ]);
    }

    // ─────────────────────────────────────────────────────────
    //  Default sample data (replace via config/portfolio.php)
    // ─────────────────────────────────────────────────────────

    private function defaultProjects(): array
    {
        return [
            [
                'title'       => 'E-Commerce Platform',
                'description' => 'A full-featured online store with cart, checkout, Stripe payments, and an admin dashboard. Built for performance with Redis caching.',
                'category'    => 'Web App',
                'stack'       => ['Laravel', 'Vue.js', 'Tailwind', 'Stripe', 'Redis'],
                'image'       => null,
                'demo'        => '#',
                'repo'        => '#',
            ],
            [
                'title'       => 'REST API Service',
                'description' => 'A versioned REST API for a mobile app, featuring OAuth2 authentication, rate limiting, and comprehensive OpenAPI documentation.',
                'category'    => 'API',
                'stack'       => ['Laravel', 'Sanctum', 'MySQL', 'Swagger'],
                'image'       => null,
                'demo'        => null,
                'repo'        => '#',
            ],
            [
                'title'       => 'Dashboard UI Kit',
                'description' => 'A reusable component library and admin dashboard template with dark mode, responsive layout, and accessible interactive components.',
                'category'    => 'UI/UX',
                'stack'       => ['Tailwind CSS', 'Alpine.js', 'Blade'],
                'image'       => null,
                'demo'        => '#',
                'repo'        => '#',
            ],
            [
                'title'       => 'Task Management App',
                'description' => 'A Kanban-style project management tool with real-time updates via Laravel Echo, drag-and-drop boards, and team collaboration features.',
                'category'    => 'Web App',
                'stack'       => ['Laravel', 'Vue.js', 'Pusher', 'PostgreSQL'],
                'image'       => null,
                'demo'        => '#',
                'repo'        => '#',
            ],
            [
                'title'       => 'Analytics API',
                'description' => 'A lightweight analytics ingestion API that processes millions of events per day, with aggregation pipelines and a query interface.',
                'category'    => 'API',
                'stack'       => ['Laravel', 'ClickHouse', 'Redis', 'Queue'],
                'image'       => null,
                'demo'        => null,
                'repo'        => '#',
            ],
            [
                'title'       => 'Portfolio CMS',
                'description' => 'A headless CMS built with Laravel that powers this portfolio — manage projects, skills, and experience entries through a clean admin interface.',
                'category'    => 'Web App',
                'stack'       => ['Laravel', 'Filament', 'SQLite', 'Vite'],
                'image'       => null,
                'demo'        => '#',
                'repo'        => '#',
            ],
        ];
    }

    private function defaultExperience(): array
    {
        return [
            [
                'type'        => 'work',
                'title'       => 'Senior Full-Stack Developer',
                'company'     => 'Acme Tech Co.',
                'period'      => '2022 — Present',
                'description' => 'Lead developer on the core product team. Architected a microservices migration, reduced API response times by 60%, and mentored junior engineers.',
            ],
            [
                'type'        => 'work',
                'title'       => 'Full-Stack Developer',
                'company'     => 'Startup Studio',
                'period'      => '2020 — 2022',
                'description' => 'Built MVPs for early-stage startups across fintech and e-commerce verticals. Delivered 8 projects on time and within budget.',
            ],
            [
                'type'        => 'education',
                'title'       => 'Bachelor of Computer Science',
                'company'     => 'University of Technology',
                'period'      => '2016 — 2020',
                'description' => 'Graduated with honours. Specialised in software engineering and distributed systems. Final thesis on optimising database query planning.',
            ],
        ];
    }
}
