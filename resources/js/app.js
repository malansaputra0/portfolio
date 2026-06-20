import './bootstrap';

/* ─────────────────────────────────────────
   Typewriter effect for the hero terminal
───────────────────────────────────────── */
function typewriter(elementId, lines, speed = 60) {
    const el = document.getElementById(elementId);
    if (!el) return;

    let lineIndex = 0;
    let charIndex = 0;
    let currentText = '';
    let isDeleting = false;
    let pauseCounter = 0;

    function type() {
        const currentLine = lines[lineIndex];

        if (!isDeleting) {
            currentText = currentLine.substring(0, charIndex + 1);
            charIndex++;

            if (charIndex === currentLine.length) {
                pauseCounter++;
                if (pauseCounter < 30) {
                    setTimeout(type, 100);
                    return;
                }
                pauseCounter = 0;
                isDeleting = true;
            }
        } else {
            currentText = currentLine.substring(0, charIndex - 1);
            charIndex--;

            if (charIndex === 0) {
                isDeleting = false;
                lineIndex = (lineIndex + 1) % lines.length;
            }
        }

        el.textContent = currentText;
        const delay = isDeleting ? speed / 2 : speed;
        setTimeout(type, delay);
    }

    type();
}

/* ─────────────────────────────────────────
   Intersection Observer for fade-in animations
───────────────────────────────────────── */
function initScrollAnimations() {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                    entry.target.classList.remove('opacity-0', 'translate-y-6');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.1, rootMargin: '0px 0px -50px 0px' }
    );

    document.querySelectorAll('[data-animate]').forEach((el) => {
        el.classList.add('opacity-0', 'translate-y-6', 'transition-all', 'duration-700', 'ease-out');
        observer.observe(el);
    });
}

/* ─────────────────────────────────────────
   Sticky nav: add shadow + bg on scroll
───────────────────────────────────────── */
function initStickyNav() {
    const nav = document.getElementById('main-nav');
    if (!nav) return;

    window.addEventListener('scroll', () => {
        if (window.scrollY > 40) {
            nav.classList.add('shadow-lg', 'shadow-navy-950/60', 'bg-navy-900/95');
            nav.classList.remove('bg-transparent');
        } else {
            nav.classList.remove('shadow-lg', 'shadow-navy-950/60', 'bg-navy-900/95');
            nav.classList.add('bg-transparent');
        }
    }, { passive: true });
}

/* ─────────────────────────────────────────
   Mobile menu toggle
───────────────────────────────────────── */
function initMobileMenu() {
    const toggle = document.getElementById('mobile-menu-toggle');
    const menu   = document.getElementById('mobile-menu');
    if (!toggle || !menu) return;

    toggle.addEventListener('click', () => {
        const isOpen = menu.classList.toggle('hidden');
        toggle.setAttribute('aria-expanded', String(!isOpen));
    });

    // Close on link click
    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => menu.classList.add('hidden'));
    });
}

/* ─────────────────────────────────────────
   Project filter tabs
───────────────────────────────────────── */
function initProjectFilter() {
    const tabs = document.querySelectorAll('[data-filter]');
    const cards = document.querySelectorAll('[data-category]');
    if (!tabs.length) return;

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const filter = tab.dataset.filter;

            // Update active tab
            tabs.forEach((t) => {
                t.classList.remove('bg-indigo-500', 'text-white');
                t.classList.add('text-slate-400', 'hover:text-white');
            });
            tab.classList.add('bg-indigo-500', 'text-white');
            tab.classList.remove('text-slate-400', 'hover:text-white');

            // Show/hide cards
            cards.forEach((card) => {
                if (filter === 'all' || card.dataset.category === filter) {
                    card.style.display = '';
                    card.style.animation = 'fadeUp 0.4s ease forwards';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
}

/* ─────────────────────────────────────────
   Contact form submission (AJAX)
───────────────────────────────────────── */
function initContactForm() {
    const form = document.getElementById('contact-form');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const btn = form.querySelector('[type="submit"]');
        const status = document.getElementById('form-status');
        btn.disabled = true;
        btn.textContent = 'Sending…';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify(Object.fromEntries(new FormData(form))),
            });

            const data = await response.json();

            if (response.ok) {
                status.textContent = '✓ Message sent! I\'ll get back to you soon.';
                status.className = 'mt-4 text-sm text-green-400';
                form.reset();
            } else {
                throw new Error(data.message || 'Something went wrong.');
            }
        } catch (err) {
            status.textContent = `✗ ${err.message}`;
            status.className = 'mt-4 text-sm text-red-400';
        } finally {
            btn.disabled = false;
            btn.textContent = 'Send Message';
        }
    });
}

/* ─────────────────────────────────────────
   Boot everything on DOMContentLoaded
───────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
    typewriter('hero-typewriter', [
        'Full-Stack Developer.',
        'UI/UX Enthusiast.',
        'Problem Solver.',
        'Open Source Contributor.',
    ]);

    initScrollAnimations();
    initStickyNav();
    initMobileMenu();
    initProjectFilter();
    initContactForm();
});
