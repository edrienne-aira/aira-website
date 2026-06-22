/**
 * AIRA Website — Main JavaScript
 * Premium Enterprise AI Company
 *
 * Architecture: Factory functions returning { init, destroy }.
 * Each module self-checks for relevant DOM elements before initializing.
 */

/* ============================================================
   UTILITIES
   ============================================================ */
const utils = {
    debounce(fn, ms) {
        let timer;
        return function (...args) {
            clearTimeout(timer);
            timer = setTimeout(() => fn.apply(this, args), ms);
        };
    },

    hasReducedMotion() {
        return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    },

    getCurrentPage() {
        const body = document.body;
        return body.getAttribute('data-route') || 'home';
    }
};

/* ============================================================
   MODULE: Navigation
   ============================================================ */
const Navigation = () => {
    const navbar = document.querySelector('.navbar');
    const toggle = document.querySelector('.navbar__toggle');
    const mobileMenu = document.querySelector('.navbar__mobile');
    const mobileLinks = document.querySelectorAll('.navbar__mobile-link');
    const scrollThreshold = 30;
    let isMenuOpen = false;

    if (!navbar) return { init() {}, destroy() {} };

    function onScroll() {
        if (window.scrollY > scrollThreshold) {
            navbar.classList.add('is-scrolled');
        } else {
            navbar.classList.remove('is-scrolled');
        }
    }

    function toggleMenu() {
        isMenuOpen = !isMenuOpen;
        toggle?.setAttribute('aria-expanded', String(isMenuOpen));
        toggle?.classList.toggle('is-open', isMenuOpen);
        mobileMenu?.classList.toggle('is-open', isMenuOpen);
        mobileMenu?.setAttribute('aria-hidden', String(!isMenuOpen));
        document.body.style.overflow = isMenuOpen ? 'hidden' : '';
    }

    function closeMenu() {
        if (!isMenuOpen) return;
        isMenuOpen = false;
        toggle?.classList.remove('is-open');
        toggle?.setAttribute('aria-expanded', 'false');
        mobileMenu?.classList.remove('is-open');
        mobileMenu?.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    return {
        init() {
            onScroll();
            window.addEventListener('scroll', utils.debounce(onScroll, 10), { passive: true });
            toggle?.addEventListener('click', toggleMenu);
            mobileLinks.forEach(link => link.addEventListener('click', closeMenu));
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && isMenuOpen) closeMenu();
            });
        },
        destroy() {
            window.removeEventListener('scroll', onScroll);
        }
    };
};

/* ============================================================
   MODULE: Scroll Animations (IntersectionObserver)
   ============================================================ */
const ScrollAnimations = () => {
    const elements = document.querySelectorAll('.animate-in');
    if (!elements.length) return { init() {}, destroy() {} };

    if (utils.hasReducedMotion()) {
        elements.forEach(el => el.classList.add('is-visible'));
        return { init() {}, destroy() {} };
    }

    let observer;

    return {
        init() {
            observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
            );
            elements.forEach(el => observer.observe(el));
        },
        destroy() {
            observer?.disconnect();
        }
    };
};

/* ============================================================
   MODULE: Counters
   ============================================================ */
const Counters = () => {
    const counters = document.querySelectorAll('.counter');
    if (!counters.length) return { init() {}, destroy() {} };

    if (utils.hasReducedMotion()) {
        counters.forEach(c => {
            const target = parseInt(c.dataset.target, 10);
            if (!isNaN(target)) c.textContent = target + (c.dataset.suffix || '+');
        });
        return { init() {}, destroy() {} };
    }

    let observer;
    const animated = new Set();

    function animateCounter(counter) {
        const target = parseInt(counter.dataset.target, 10);
        if (isNaN(target) || animated.has(counter)) return;
        animated.add(counter);

        const duration = 1500;
        const suffix = counter.dataset.suffix || '+';

        function step(timestamp, start) {
            if (!start) start = timestamp;
            const progress = Math.min((timestamp - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            counter.textContent = Math.floor(eased * target) + suffix;
            if (progress < 1) {
                requestAnimationFrame(t => step(t, start));
            } else {
                counter.textContent = target + suffix;
            }
        }
        requestAnimationFrame(t => step(t));
    }

    return {
        init() {
            observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            animateCounter(entry.target);
                            observer.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.5 }
            );
            counters.forEach(c => observer.observe(c));
        },
        destroy() {
            observer?.disconnect();
        }
    };
};

/* ============================================================
   MODULE: Accordion
   ============================================================ */
const Accordion = () => {
    const items = document.querySelectorAll('.accordion__item');
    if (!items.length) return { init() {}, destroy() {} };

    function toggleItem(item) {
        const isOpen = item.classList.contains('accordion__item--open');

        // Close all others (single-open behavior)
        items.forEach(other => {
            other.classList.remove('accordion__item--open');
            other.querySelector('.accordion__trigger')?.setAttribute('aria-expanded', 'false');
        });

        if (!isOpen) {
            item.classList.add('accordion__item--open');
            item.querySelector('.accordion__trigger')?.setAttribute('aria-expanded', 'true');
        }
    }

    return {
        init() {
            items.forEach(item => {
                const trigger = item.querySelector('.accordion__trigger');
                trigger?.addEventListener('click', () => toggleItem(item));
                trigger?.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        toggleItem(item);
                    }
                });
            });
        },
        destroy() {}
    };
};

/* ============================================================
   MODULE: Filter (Case Studies / Blog categories)
   ============================================================ */
const Filter = () => {
    const bar = document.querySelector('.filter-bar');
    if (!bar) return { init() {}, destroy() {} };

    const btns = bar.querySelectorAll('.filter-bar__btn');
    const targets = document.querySelectorAll('[data-category]');
    if (!btns.length || !targets.length) return { init() {}, destroy() {} };

    function filter(category) {
        btns.forEach(btn => {
            btn.classList.toggle('filter-bar__btn--active', btn.dataset.filter === category);
        });
        targets.forEach(item => {
            const match = category === 'all' || item.dataset.category === category;
            item.style.display = match ? '' : 'none';
            if (match) {
                item.style.opacity = '0';
                item.style.transition = 'opacity 300ms ease';
                requestAnimationFrame(() => { item.style.opacity = '1'; });
            }
        });
    }

    return {
        init() {
            btns.forEach(btn => btn.addEventListener('click', () => filter(btn.dataset.filter)));
        },
        destroy() {}
    };
};

/* ============================================================
   MODULE: Contact Form
   ============================================================ */
const ContactForm = () => {
    const form = document.querySelector('.contact-form');
    if (!form) return { init() {}, destroy() {} };

    const successMsg = document.querySelector('.form-success');

    function showError(input, message) {
        const group = input.closest('.form-group');
        if (!group) return;
        input.classList.add('form-input--error');
        const errorEl = group.querySelector('.form-error');
        if (errorEl) {
            errorEl.textContent = message;
            errorEl.classList.add('is-visible');
        }
    }

    function clearError(input) {
        const group = input.closest('.form-group');
        if (!group) return;
        input.classList.remove('form-input--error');
        const errorEl = group.querySelector('.form-error');
        errorEl?.classList.remove('is-visible');
    }

    function validate() {
        let isValid = true;
        form.querySelectorAll('.form-input, .form-select').forEach(i => clearError(i));

        const name = form.querySelector('#name');
        const email = form.querySelector('#email');
        const message = form.querySelector('#message');

        if (name && !name.value.trim()) {
            showError(name, 'Please enter your name.');
            isValid = false;
        }
        if (email) {
            if (!email.value.trim()) {
                showError(email, 'Please enter your email.');
                isValid = false;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
                showError(email, 'Please enter a valid email address.');
                isValid = false;
            }
        }
        if (message && !message.value.trim()) {
            showError(message, 'Please enter your message.');
            isValid = false;
        }
        return isValid;
    }

    return {
        init() {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                if (!validate()) return;

                const btn = form.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.textContent = 'Sending...';
                }
                setTimeout(() => {
                    form.style.display = 'none';
                    successMsg?.classList.add('is-visible');
                    if (btn) {
                        btn.disabled = false;
                        btn.textContent = 'Send Message';
                    }
                }, 1500);
            });
            form.querySelectorAll('.form-input, .form-select').forEach(input => {
                input.addEventListener('input', () => clearError(input));
                input.addEventListener('blur', () => { if (input.value.trim()) clearError(input); });
            });
        },
        destroy() {}
    };
};

/* ============================================================
   MODULE: Smooth Scroll
   ============================================================ */
const SmoothScroll = () => {
    const links = document.querySelectorAll('a[href^="#"]');
    if (!links.length) return { init() {}, destroy() {} };

    function handleClick(e) {
        const href = e.currentTarget.getAttribute('href');
        if (!href || href === '#') return;

        const target = document.querySelector(href);
        if (!target) return;

        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    return {
        init() {
            links.forEach(link => link.addEventListener('click', handleClick));
        },
        destroy() {}
    };
};

/* ============================================================
   MODULE: Cursor Glow
   ============================================================ */
const CursorGlow = () => {
    if (utils.hasReducedMotion()) return { init() {}, destroy() {} };
    if ('ontouchstart' in window) return { init() {}, destroy() {} };

    let glow, raf;

    function onMove(e) {
        if (!glow) return;
        if (raf) cancelAnimationFrame(raf);
        raf = requestAnimationFrame(() => {
            glow.style.left = e.clientX + 'px';
            glow.style.top = e.clientY + 'px';
        });
    }

    return {
        init() {
            glow = document.createElement('div');
            glow.className = 'cursor-glow';
            glow.style.opacity = '0';
            document.body.appendChild(glow);

            setTimeout(() => { if (glow) glow.style.opacity = '1'; }, 500);
            window.addEventListener('mousemove', onMove, { passive: true });
        },
        destroy() {
            window.removeEventListener('mousemove', onMove);
            glow?.remove();
        }
    };
};

/* ============================================================
   MODULE: Parallax Dots
   ============================================================ */
const ParallaxDots = () => {
    const grids = document.querySelectorAll('.dot-grid');
    if (!grids.length || utils.hasReducedMotion()) return { init() {}, destroy() {} };

    let ticking = false;

    function onScroll() {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
            const scrollY = window.scrollY;
            grids.forEach(grid => {
                const rect = grid.parentElement.getBoundingClientRect();
                if (rect.bottom > 0 && rect.top < window.innerHeight) {
                    const speed = 0.03;
                    grid.style.transform = `translateY(${scrollY * speed}px)`;
                }
            });
            ticking = false;
        });
    }

    return {
        init() {
            window.addEventListener('scroll', onScroll, { passive: true });
        },
        destroy() {
            window.removeEventListener('scroll', onScroll);
        }
    };
};

/* ============================================================
   MODULE: Image Reveal
   ============================================================ */
const ImageReveal = () => {
    const images = document.querySelectorAll('.image-reveal');
    if (!images.length) return { init() {}, destroy() {} };
    if (utils.hasReducedMotion()) {
        images.forEach(el => el.classList.add('is-visible'));
        return { init() {}, destroy() {} };
    }

    let observer;
    return {
        init() {
            observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15 });
            images.forEach(el => observer.observe(el));
        },
        destroy() { observer?.disconnect(); }
    };
};

/* ============================================================
   MODULE: Animated Dividers
   ============================================================ */
const AnimatedDividers = () => {
    const dividers = document.querySelectorAll('.section-divider');
    if (!dividers.length) return { init() {}, destroy() {} };
    if (utils.hasReducedMotion()) {
        dividers.forEach(el => el.classList.add('is-visible'));
        return { init() {}, destroy() {} };
    }

    let observer;
    return {
        init() {
            observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.3 });
            dividers.forEach(el => observer.observe(el));
        },
        destroy() { observer?.disconnect(); }
    };
};

/* ============================================================
   MODULE: Card Tilt (3D Perspective)
   ============================================================ */
const CardTilt = () => {
    const cards = document.querySelectorAll('.card-tilt');
    if (!cards.length || utils.hasReducedMotion()) return { init() {}, destroy() {} };

    function onMove(e) {
        const card = e.currentTarget;
        const rect = card.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width - 0.5;
        const y = (e.clientY - rect.top) / rect.height - 0.5;
        const tilt = 8;
        card.style.transform = `perspective(1000px) rotateY(${x * tilt}deg) rotateX(${-y * tilt}deg)`;
    }

    function onLeave(e) {
        e.currentTarget.style.transform = 'perspective(1000px) rotateY(0deg) rotateX(0deg)';
    }

    return {
        init() {
            cards.forEach(card => {
                card.addEventListener('mousemove', onMove, { passive: true });
                card.addEventListener('mouseleave', onLeave);
            });
        },
        destroy() {
            cards.forEach(card => {
                card.removeEventListener('mousemove', onMove);
                card.removeEventListener('mouseleave', onLeave);
            });
        }
    };
};

/* ============================================================
   MODULE: Word Reveal
   ============================================================ */
const WordReveal = () => {
    const headings = document.querySelectorAll('.word-reveal');
    if (!headings.length) return { init() {}, destroy() {} };
    if (utils.hasReducedMotion()) {
        headings.forEach(h => { h.querySelectorAll('span').forEach(s => s.classList.add('is-visible')); });
        return { init() {}, destroy() {} };
    }

    headings.forEach(h => {
        const words = h.textContent.trim().split(/\s+/);
        h.innerHTML = words.map(w => `<span>${w}</span>`).join(' ');
    });

    let observer;
    return {
        init() {
            observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const spans = entry.target.querySelectorAll('span');
                        spans.forEach((span, i) => {
                            span.style.transitionDelay = i * 80 + 'ms';
                            span.classList.add('is-visible');
                        });
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            headings.forEach(h => observer.observe(h));
        },
        destroy() { observer?.disconnect(); }
    };
};

/* ============================================================
   MODULE: Light Streak
   ============================================================ */
const LightStreak = () => {
    const streak = document.querySelector('.light-streak');
    if (!streak || utils.hasReducedMotion()) return { init() {}, destroy() {} };

    return {
        init() {
            setTimeout(() => streak.classList.add('animate'), 800);
        },
        destroy() {}
    };
};

/* ============================================================
   MODULE: Glass Particles (Animated Background Drift)
   ============================================================ */
const GlassParticles = () => {
    const particles = document.querySelectorAll('.particle-tinted');
    if (!particles.length || utils.hasReducedMotion()) return { init() {}, destroy() {} };

    let animationId;
    const data = [];

    function initParticles() {
        particles.forEach((el, i) => {
            const startX = parseFloat(el.style.left) || (10 + Math.random() * 80);
            const startY = parseFloat(el.style.top) || (10 + Math.random() * 40);
            const phase = Math.random() * Math.PI * 2;
            data.push({
                el,
                baseX: startX,
                baseY: startY,
                phase,
                amp: 0.3 + Math.random() * 0.5,
            });
            el.style.left = startX + '%';
            el.style.top = startY + '%';
        });
    }

    function animate() {
        const t = Date.now() / 1000;
        data.forEach(p => {
            const dx = Math.sin(t * 0.3 + p.phase) * p.amp;
            const dy = Math.cos(t * 0.2 + p.phase) * (p.amp * 0.6);
            p.el.style.transform = `translate(${dx.toFixed(2)}px, ${dy.toFixed(2)}px)`;
        });
        animationId = requestAnimationFrame(animate);
    }

    return {
        init() {
            initParticles();
            animate();
        },
        destroy() {
            cancelAnimationFrame(animationId);
            data.length = 0;
        }
    };
};

/* ============================================================
   MODULE: HeroVideo (Background Video)
   ============================================================ */
const HeroVideo = () => {
    const video = document.querySelector('.hero-video');
    if (!video) return { init() {}, destroy() {} };

    // Respect reduced motion — remove video entirely
    if (utils.hasReducedMotion()) {
        video.remove();
        return { init() {}, destroy() {} };
    }

    let observer;

    function onCanPlay() {
        video.classList.add('is-loaded');
    }

    return {
        init() {
            video.addEventListener('canplaythrough', onCanPlay, { once: true });

            // Pause video when scrolled out of viewport to save resources
            observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        video.play().catch(() => {});
                    } else {
                        video.pause();
                    }
                });
            }, { threshold: 0.1 });
            observer.observe(video);
        },
        destroy() {
            video.removeEventListener('canplaythrough', onCanPlay);
            observer?.disconnect();
        }
    };
};

/* ============================================================
   MODULE: Button Glow Track
   ============================================================ */
const ButtonGlow = () => {
    const btns = document.querySelectorAll('.btn-glow');
    if (!btns.length || utils.hasReducedMotion()) return { init() {}, destroy() {} };

    function onMove(e) {
        const rect = e.currentTarget.getBoundingClientRect();
        const x = ((e.clientX - rect.left) / rect.width) * 100;
        const y = ((e.clientY - rect.top) / rect.height) * 100;
        e.currentTarget.style.setProperty('--mouse-x', x + '%');
        e.currentTarget.style.setProperty('--mouse-y', y + '%');
    }

    return {
        init() {
            btns.forEach(btn => btn.addEventListener('mousemove', onMove, { passive: true }));
        },
        destroy() {
            btns.forEach(btn => btn.removeEventListener('mousemove', onMove));
        }
    };
};

/* ============================================================
   MODULE: ThemeToggle
   ============================================================ */
const ThemeToggle = () => {
    const btns = document.querySelectorAll('.theme-toggle');
    if (!btns.length) return { init() {}, destroy() {} };

    const sunIcons = document.querySelectorAll('.theme-toggle-sun');
    const moonIcons = document.querySelectorAll('.theme-toggle-moon');
    const labels = document.querySelectorAll('.theme-toggle-label');
    const metaThemeColor = document.getElementById('theme-color');
    const html = document.documentElement;

    function getTheme() {
        return html.getAttribute('data-theme') || 'dark';
    }

    function setTheme(theme) {
        html.setAttribute('data-theme', theme);
        localStorage.setItem('aira-theme', theme);

        const isDark = theme === 'dark';
        sunIcons.forEach(el => el.classList.toggle('hidden', !isDark));
        moonIcons.forEach(el => el.classList.toggle('hidden', isDark));
        labels.forEach(el => {
            el.textContent = isDark ? 'Light Mode' : 'Dark Mode';
        });

        if (metaThemeColor) {
            metaThemeColor.content = isDark ? '#000000' : '#f8f9fa';
        }
    }

    function toggleTheme(e) {
        e.preventDefault();
        const current = getTheme();
        const next = current === 'dark' ? 'light' : 'dark';

        html.classList.add('theme-transition-active');
        setTheme(next);
        setTimeout(() => {
            html.classList.remove('theme-transition-active');
        }, 400);
    }

    return {
        init() {
            const current = getTheme();
            const isDark = current === 'dark';
            sunIcons.forEach(el => el.classList.toggle('hidden', !isDark));
            moonIcons.forEach(el => el.classList.toggle('hidden', isDark));
            labels.forEach(el => {
                el.textContent = isDark ? 'Light Mode' : 'Dark Mode';
            });

            if (metaThemeColor) {
                metaThemeColor.content = isDark ? '#000000' : '#f8f9fa';
            }

            btns.forEach(btn => btn.addEventListener('click', toggleTheme));
        },
        destroy() {
            btns.forEach(btn => btn.removeEventListener('click', toggleTheme));
        }
    };
};

/* ============================================================
   INITIALIZATION
   ============================================================ */
document.addEventListener('DOMContentLoaded', () => {
    [
        Navigation(),
        ThemeToggle(),
        CursorGlow(),
        ParallaxDots(),
        ScrollAnimations(),
        Counters(),
        Accordion(),
        Filter(),
        ContactForm(),
        SmoothScroll(),
        ImageReveal(),
        AnimatedDividers(),
        ButtonGlow(),
        CardTilt(),
        WordReveal(),
        LightStreak(),
        GlassParticles(),
        HeroVideo()
    ].forEach(m => m.init());
});
