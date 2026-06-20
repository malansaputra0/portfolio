# ⚡ Laravel Portfolio

A personal portfolio website built with **Laravel 11**, **Tailwind CSS 3**, and **Vite** — deployable to **Vercel** in minutes.

---

## ✨ Features

- **Hero section** with animated typewriter effect and terminal-style JSON card
- **About section** with photo, bio paragraphs, and stat counters
- **Skills section** grouped by category (Frontend, Backend, Tooling, Platforms)
- **Work / Projects section** with filterable cards, live-demo and GitHub links, tech-stack badges
- **Experience & Education timeline** with icon differentiation
- **Contact form** with AJAX submission, CSRF protection, and optional email delivery
- Dark, developer-aesthetic design using Space Grotesk + Inter + JetBrains Mono
- Scroll-triggered fade animations via Intersection Observer
- Sticky navigation with backdrop blur
- Fully responsive (mobile-first)
- SEO meta tags & Open Graph
- Custom 404 and 500 error pages

---

## 🗂 Project Structure

```
portfolio/
├── api/
│   └── index.php              # Vercel PHP runtime entry point
├── app/
│   ├── Http/Controllers/
│   │   └── PortfolioController.php
│   ├── Mail/
│   │   └── ContactMail.php
│   └── Providers/
│       └── AppServiceProvider.php
├── config/
│   ├── portfolio.php          # ← EDIT THIS to personalise your site
│   ├── app.php
│   ├── cache.php
│   ├── database.php
│   ├── filesystems.php
│   ├── logging.php
│   ├── mail.php
│   ├── session.php
│   └── view.php
├── public/
│   ├── index.php
│   ├── favicon.svg
│   └── .htaccess
├── resources/
│   ├── css/app.css            # Tailwind directives + custom components
│   ├── js/
│   │   ├── app.js             # Typewriter, scroll animations, filter, form
│   │   └── bootstrap.js
│   └── views/
│       ├── layouts/app.blade.php
│       ├── home.blade.php
│       ├── partials/social-icon.blade.php
│       ├── emails/contact.blade.php
│       └── errors/{404,500}.blade.php
├── routes/
│   ├── web.php
│   └── console.php
├── storage/                   # Runtime storage (git-ignored contents)
├── .env.example
├── .gitignore
├── composer.json
├── package.json
├── postcss.config.js
├── tailwind.config.js
├── vite.config.js
└── vercel.json
```

---

## 🚀 Quick Start (Local Development)

### Prerequisites

| Tool | Min version |
|------|-------------|
| PHP  | 8.2 |
| Composer | 2.x |
| Node.js | 18.x |
| npm  | 9.x |

### 1 — Clone & install

```bash
git clone https://github.com/yourusername/portfolio.git
cd portfolio

# PHP dependencies
composer install

# Node dependencies
npm install
```

### 2 — Environment setup

```bash
cp .env.example .env
php artisan key:generate
```

Open `.env` and fill in your personal details:

```dotenv
PORTFOLIO_NAME="Jane Doe"
PORTFOLIO_ROLE="Full-Stack Developer"
PORTFOLIO_LOCATION="Bandung, Indonesia"
PORTFOLIO_EMAIL="jane@example.com"
PORTFOLIO_GITHUB="https://github.com/janedoe"
PORTFOLIO_LINKEDIN="https://linkedin.com/in/janedoe"
```

### 3 — Start the dev servers

```bash
# Terminal 1 — Vite (CSS + JS hot reload)
npm run dev

# Terminal 2 — Laravel
php artisan serve
```

Visit **http://localhost:8000** — changes to Blade, CSS, and JS reload instantly.

---

## 🎨 Personalising Your Content

All content is driven by **`config/portfolio.php`**. You never need to touch controllers or Blade files for normal customisation.

### Personal info

```php
// config/portfolio.php
'name'             => env('PORTFOLIO_NAME', 'Your Name'),
'role'             => env('PORTFOLIO_ROLE', 'Full-Stack Developer'),
'location'         => env('PORTFOLIO_LOCATION', 'Remote'),
'tagline'          => 'I build elegant, performant web apps...',
'years_experience' => 3,
'photo'            => 'https://your-cdn.com/your-photo.jpg',
'resume_url'       => 'https://your-cdn.com/resume.pdf',
```

> **Tip:** Store secrets (email, API keys) in `.env`. Store non-secret content (tagline, about paragraphs, projects) directly in `config/portfolio.php`.

### Adding a project

```php
'projects' => [
    [
        'title'       => 'My Awesome App',
        'description' => 'Short description of what it does and the problem it solves.',
        'category'    => 'Web App',      // must match a value in 'project_categories'
        'stack'       => ['Laravel', 'Vue.js', 'MySQL'],
        'image'       => 'https://your-cdn.com/screenshot.png', // or null for auto-placeholder
        'demo'        => 'https://myapp.com',   // or null to hide button
        'repo'        => 'https://github.com/you/myapp', // or null to hide button
    ],
    // ...
],
```

### Adding a category filter

```php
'project_categories' => ['Web App', 'API', 'UI/UX', 'Mobile'],
//                                                    ^^^^^^^^ new tab appears automatically
```

### Adding skills

```php
'skills' => [
    'Frontend'  => ['HTML5', 'Vue.js', 'React', 'Tailwind CSS'],
    'Backend'   => ['PHP', 'Laravel', 'Node.js', 'Python'],
    'DevOps'    => ['Docker', 'GitHub Actions', 'Nginx'],  // ← new category
],
```

### Typewriter phrases

Edit `resources/js/app.js`, line near the bottom of the file:

```js
typewriter('hero-typewriter', [
    'Full-Stack Developer.',
    'Open Source Contributor.',
    'Your custom phrase here.',
]);
```

---

## 📬 Contact Form — Email Setup

By default the form logs submissions. To actually send emails:

### Step 1 — Uncomment `Mail::to(...)` in the controller

```php
// app/Http/Controllers/PortfolioController.php  ~line 55
Mail::to(config('portfolio.email'))->send(new ContactMail($validated));
```

### Step 2 — Add your SMTP credentials to `.env`

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailgun.org
MAIL_PORT=587
MAIL_USERNAME=postmaster@mg.yourdomain.com
MAIL_PASSWORD=your-mailgun-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=portfolio@yourdomain.com
MAIL_FROM_NAME="Your Name Portfolio"
PORTFOLIO_EMAIL=you@yourdomain.com
```

> **Free options:** [Mailgun](https://mailgun.com) (5 000 emails/mo free), [Resend](https://resend.com) (3 000/mo free), [Brevo](https://brevo.com) (300/day free).

---

## ☁️ Deploying to Vercel

### Prerequisites
- A [Vercel account](https://vercel.com) (free tier works)
- Your project pushed to a GitHub / GitLab / Bitbucket repository

### Step 1 — Push to GitHub

```bash
git init
git add .
git commit -m "Initial commit"
git remote add origin https://github.com/yourusername/portfolio.git
git push -u origin main
```

### Step 2 — Import on Vercel

1. Go to [vercel.com/new](https://vercel.com/new)
2. Click **"Import Git Repository"** and select your repo
3. Vercel auto-detects `vercel.json` — no framework preset needed
4. Set **Root Directory** to `/` (default)

### Step 3 — Add Environment Variables

In the Vercel dashboard → **Settings → Environment Variables**, add:

| Key | Value |
|-----|-------|
| `APP_KEY` | Run `php artisan key:generate --show` locally and paste the result |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | `https://your-project.vercel.app` |
| `PORTFOLIO_NAME` | `Your Name` |
| `PORTFOLIO_EMAIL` | `you@example.com` |
| `PORTFOLIO_GITHUB` | `https://github.com/yourusername` |
| `PORTFOLIO_LINKEDIN` | `https://linkedin.com/in/yourusername` |
| `MAIL_*` | *(optional, for contact form email)* |

### Step 4 — Deploy

Click **Deploy**. Vercel will:
1. Run `composer install --no-dev --optimize-autoloader`
2. Run `npm ci && npm run build` (Vite compiles CSS + JS)
3. Run `php artisan config:cache && route:cache && view:cache`
4. Serve all requests through `api/index.php` via the PHP runtime

Your site will be live at `https://your-project.vercel.app` in ~60 seconds.

### Custom Domain

In Vercel → **Settings → Domains** → add your domain (e.g. `janedoe.dev`). Vercel provisions a free TLS certificate automatically.

---

## 🔑 Vercel PHP Runtime Notes

The project uses [`vercel-php@0.7.2`](https://github.com/vercel-community/php) which runs PHP 8.3.

**Key constraints on Vercel's serverless platform:**

| Concern | Solution used |
|---------|---------------|
| Read-only filesystem | `api/index.php` redirects storage to `/tmp` |
| No persistent sessions | `SESSION_DRIVER=cookie` (encrypted, client-side) |
| No persistent cache | `CACHE_DRIVER=array` (per-request, no warm cache) |
| No database | Static data from `config/portfolio.php` — no DB needed |
| Cold starts | Config/route/view caches baked at build time |

---

## 🛠 Available Commands

```bash
# Development
npm run dev          # Start Vite dev server with HMR
php artisan serve    # Start Laravel dev server

# Production build
npm run build        # Compile & minify assets to public/build/

# Laravel utilities
php artisan key:generate          # Generate APP_KEY
php artisan config:cache          # Cache config for production
php artisan route:cache           # Cache routes for production
php artisan view:cache            # Pre-compile Blade templates
php artisan config:clear          # Clear config cache (dev)
php artisan cache:clear           # Clear application cache
```

---

## 🎨 Design Customisation

### Colours

Edit `tailwind.config.js` → `theme.extend.colors`:

```js
colors: {
    navy: {
        900: '#0F172A',   // page background
        800: '#1E293B',   // cards
    },
    indigo: {
        500: '#6366F1',   // primary accent — change this to your brand colour
    },
}
```

### Fonts

Edit the `@import` at the top of `resources/css/app.css` to swap Google Fonts:

```css
@import url('https://fonts.googleapis.com/css2?family=YOUR+FONT...');
```

Then update `tailwind.config.js` → `theme.extend.fontFamily`.

---

## 📄 License

MIT — feel free to use this as a starting point for your own portfolio.
