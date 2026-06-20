<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Personal Information
    |--------------------------------------------------------------------------
    | Update these values with your own details. These are used throughout
    | the portfolio site in the hero, about section, footer, and meta tags.
    */

    'name'             => env('PORTFOLIO_NAME', 'Your Name'),
    'role'             => env('PORTFOLIO_ROLE', 'Full-Stack Developer'),
    'location'         => env('PORTFOLIO_LOCATION', 'Remote'),
    'tagline'          => env('PORTFOLIO_TAGLINE', 'I build elegant, performant web applications that solve real problems.'),
    'years_experience' => env('PORTFOLIO_YEARS_EXP', 3),
    'email'            => env('PORTFOLIO_EMAIL', 'you@example.com'),
    'photo'            => env('PORTFOLIO_PHOTO', null), // URL or null for placeholder
    'resume_url'       => env('PORTFOLIO_RESUME_URL', '#'),

    /*
    |--------------------------------------------------------------------------
    | Social Links
    |--------------------------------------------------------------------------
    | Keys are used as platform labels in the footer icon partial.
    | Set to null to hide a link.
    */

    'social' => [
        'github'   => env('PORTFOLIO_GITHUB',   'https://github.com/yourusername'),
        'linkedin' => env('PORTFOLIO_LINKEDIN',  'https://linkedin.com/in/yourusername'),
        'twitter'  => env('PORTFOLIO_TWITTER',   null),
        'email'    => env('PORTFOLIO_EMAIL',      'you@example.com'),
    ],

    /*
    |--------------------------------------------------------------------------
    | About Section
    |--------------------------------------------------------------------------
    | Each string in the array becomes its own paragraph.
    */

    'about' => [
        "I'm a full-stack developer with a passion for building clean, user-focused web applications. I thrive at the intersection of design and engineering — writing code that's both readable and reliable.",
        "When I'm not coding, you'll find me exploring open source projects, writing about web development, or experimenting with new frameworks and tools.",
    ],

    'stats' => [
        ['value' => '20+',  'label' => 'Projects Shipped'],
        ['value' => '3+',   'label' => 'Years Experience'],
        ['value' => '100%', 'label' => 'Client Satisfaction'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Skills
    |--------------------------------------------------------------------------
    | Grouped by category. Add, remove, or rename categories freely.
    */

    'skills' => [
        'Frontend'  => ['HTML5', 'CSS3', 'JavaScript', 'Vue.js', 'Tailwind CSS', 'Alpine.js'],
        'Backend'   => ['PHP 8.3', 'Laravel 11', 'REST APIs', 'MySQL', 'PostgreSQL', 'Redis'],
        'Tooling'   => ['Vite', 'Git', 'Composer', 'npm', 'Docker', 'Linux'],
        'Platforms' => ['Vercel', 'AWS', 'Forge', 'GitHub Actions', 'Cloudflare'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Projects
    |--------------------------------------------------------------------------
    | Each project appears as a card in the Work section.
    | 'category' must match one of the values in 'project_categories'.
    | 'image' can be null (auto-generates a placeholder) or a URL.
    | 'demo' and 'repo' can be null to hide the button.
    */

    'project_categories' => ['Web App', 'API', 'UI/UX'],

    'projects' => [
        [
            'title'       => 'E-Commerce Platform',
            'description' => 'A full-featured online store with cart, checkout, Stripe payments, and an admin dashboard built for performance with Redis caching.',
            'category'    => 'Web App',
            'stack'       => ['Laravel', 'Vue.js', 'Tailwind', 'Stripe', 'Redis'],
            'image'       => null,
            'demo'        => 'https://demo.example.com',
            'repo'        => 'https://github.com/yourusername/ecommerce',
        ],
        [
            'title'       => 'REST API Service',
            'description' => 'A versioned REST API for a mobile app featuring OAuth2 authentication, rate limiting, and comprehensive OpenAPI documentation.',
            'category'    => 'API',
            'stack'       => ['Laravel', 'Sanctum', 'MySQL', 'Swagger'],
            'image'       => null,
            'demo'        => null,
            'repo'        => 'https://github.com/yourusername/api-service',
        ],
        [
            'title'       => 'Dashboard UI Kit',
            'description' => 'A reusable component library and admin dashboard template with dark mode, responsive layout, and accessible interactive elements.',
            'category'    => 'UI/UX',
            'stack'       => ['Tailwind CSS', 'Alpine.js', 'Blade'],
            'image'       => null,
            'demo'        => 'https://demo.example.com/ui',
            'repo'        => 'https://github.com/yourusername/dashboard-kit',
        ],
        [
            'title'       => 'Task Management App',
            'description' => 'A Kanban-style project management tool with real-time updates via Laravel Echo, drag-and-drop boards, and team collaboration features.',
            'category'    => 'Web App',
            'stack'       => ['Laravel', 'Vue.js', 'Pusher', 'PostgreSQL'],
            'image'       => null,
            'demo'        => 'https://demo.example.com/tasks',
            'repo'        => 'https://github.com/yourusername/task-manager',
        ],
        [
            'title'       => 'Analytics API',
            'description' => 'A lightweight analytics ingestion API that processes millions of events per day, with aggregation pipelines and a query interface.',
            'category'    => 'API',
            'stack'       => ['Laravel', 'ClickHouse', 'Redis', 'Queue'],
            'image'       => null,
            'demo'        => null,
            'repo'        => 'https://github.com/yourusername/analytics-api',
        ],
        [
            'title'       => 'Portfolio CMS',
            'description' => 'A headless CMS that powers this portfolio — manage projects, skills, and experience entries through a clean Filament admin interface.',
            'category'    => 'Web App',
            'stack'       => ['Laravel', 'Filament', 'SQLite', 'Vite'],
            'image'       => null,
            'demo'        => null,
            'repo'        => 'https://github.com/yourusername/portfolio',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Experience & Education Timeline
    |--------------------------------------------------------------------------
    | 'type' must be 'work' or 'education' (controls the icon).
    */

    'experience' => [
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
    ],

];
