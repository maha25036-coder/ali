/**
 * Portfolio Platform - Enhanced Main JavaScript
 * Advanced animations, interactions, and UX improvements
 */

'use strict';

// ===== INITIALIZATION =====

document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle();
    initMobileMenu();
    initScrollAnimations();
    initFilters();
    initForms();
    initPageUrl();
    initMouseEffects();
    initSmoothScroll();
    initParallax();
    enhanceInteractivity();
});

function getPreferredTheme() {
    try {
        const savedTheme = localStorage.getItem('site-theme');
        if (savedTheme === 'light' || savedTheme === 'dark') {
            return savedTheme;
        }
    } catch (error) {
        // ignore storage issues
    }

    return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches
        ? 'dark'
        : 'light';
}

function applyTheme(theme) {
    const normalizedTheme = theme === 'light' ? 'light' : 'dark';
    const root = document.documentElement;
    const themeColorMeta = document.querySelector('#theme-color-meta');
    const colorSchemeMeta = document.querySelector('#color-scheme-meta');
    const toggleTexts = document.querySelectorAll('.theme-toggle-text');
    const toggleButtons = document.querySelectorAll('[data-theme-toggle]');

    root.dataset.theme = normalizedTheme;

    if (themeColorMeta) {
        themeColorMeta.setAttribute('content', normalizedTheme === 'light' ? '#f4f7fc' : '#070b16');
    }

    if (colorSchemeMeta) {
        colorSchemeMeta.setAttribute('content', normalizedTheme === 'light' ? 'light dark' : 'dark light');
    }

    toggleTexts.forEach((item) => {
        const button = item.closest('[data-theme-toggle]');
        const lightLabel = button?.dataset.labelLight || 'Light';
        const darkLabel = button?.dataset.labelDark || 'Dark';
        item.textContent = normalizedTheme === 'dark' ? lightLabel : darkLabel;
    });

    toggleButtons.forEach((button) => {
        const lightTitle = button.dataset.titleLight || 'Enable light mode';
        const darkTitle = button.dataset.titleDark || 'Enable dark mode';
        button.setAttribute('aria-pressed', normalizedTheme === 'light' ? 'true' : 'false');
        button.setAttribute('title', normalizedTheme === 'dark' ? lightTitle : darkTitle);
    });
}

function initThemeToggle() {
    const toggleButton = document.querySelector('[data-theme-toggle]');
    const initialTheme = document.documentElement.dataset.theme || getPreferredTheme();

    applyTheme(initialTheme);

    if (!toggleButton) return;

    toggleButton.addEventListener('click', () => {
        const nextTheme = (document.documentElement.dataset.theme || 'dark') === 'dark' ? 'light' : 'dark';

        try {
            localStorage.setItem('site-theme', nextTheme);
        } catch (error) {
            // ignore storage issues
        }

        applyTheme(nextTheme);
    });
}

// ===== MOBILE MENU =====

function initMobileMenu() {
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');
    const navItems = navLinks?.querySelectorAll('a');

    if (!menuToggle || !navLinks) return;

    menuToggle.addEventListener('click', () => {
        navLinks.classList.toggle('open');
        menuToggle.classList.toggle('active');
        updateMenuToggleIcon();
    });

    // Close menu when clicking on a link
    if (navItems) {
        navItems.forEach(item => {
            item.addEventListener('click', () => {
                navLinks.classList.remove('open');
                menuToggle.classList.remove('active');
            });
        });
    }

    // Close menu when clicking outside
    document.addEventListener('click', (event) => {
        if (!menuToggle.contains(event.target) && !navLinks.contains(event.target)) {
            navLinks.classList.remove('open');
            menuToggle.classList.remove('active');
        }
    });
}

function updateMenuToggleIcon() {
    const menuToggle = document.querySelector('.menu-toggle');
    if (!menuToggle) return;

    const isOpen = document.querySelector('.nav-links')?.classList.contains('open');
    menuToggle.style.transform = isOpen ? 'rotate(90deg)' : 'rotate(0deg)';
}

// ===== SCROLL ANIMATIONS =====

function initScrollAnimations() {
    const reveals = document.querySelectorAll('.reveal');

    if (!reveals.length) return;

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -50px 0px'
        });

        reveals.forEach((item, index) => {
            item.style.animationDelay = `${index * 100}ms`;
            observer.observe(item);
        });
    } else {
        reveals.forEach((item) => item.classList.add('is-visible'));
    }
}

// ===== FILTER CARDS =====

function initFilters() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const filterCards = document.querySelectorAll('.filter-card');

    if (!filterButtons.length || !filterCards.length) return;

    // Set first button as active by default
    filterButtons[0]?.classList.add('active');

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const filter = button.dataset.filter || 'all';

            // Update active button
            filterButtons.forEach((btn) => btn.classList.remove('active'));
            button.classList.add('active');

            // Animate cards
            filterCards.forEach((card) => {
                const category = card.dataset.category || '';
                const show = filter === 'all' || category === filter;

                if (show) {
                    card.style.animation = 'none';
                    setTimeout(() => {
                        card.style.display = '';
                        card.style.animation = '';
                        card.classList.add('is-visible');
                    }, 10);
                } else {
                    card.style.display = 'none';
                    card.classList.remove('is-visible');
                }
            });
        });
    });
}

// ===== FORM HANDLING =====

function initForms() {
    const forms = document.querySelectorAll('.lead-form');

    forms.forEach((form) => {
        form.addEventListener('submit', (e) => {
            const button = form.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = true;
                button.style.opacity = '0.6';
                const originalText = button.textContent;
                button.textContent = 'جارٍ الإرسال...';

                button.textContent = button.dataset.loadingText || 'Sending...';

                // Re-enable after 5 seconds as fallback
                setTimeout(() => {
                    button.disabled = false;
                    button.style.opacity = '1';
                    button.textContent = originalText;
                }, 5000);
            }
        });

        // Add smooth validation feedback
        const inputs = form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('invalid', (e) => {
                e.preventDefault();
                input.style.borderColor = 'var(--danger)';
                input.style.backgroundColor = 'rgba(255, 109, 109, 0.05)';

                setTimeout(() => {
                    input.style.borderColor = '';
                    input.style.backgroundColor = '';
                }, 3000);
            });
        });
    });
}

// ===== PAGE URL =====

function initPageUrl() {
    const pageInputs = document.querySelectorAll('input[name="page_url"]');
    pageInputs.forEach((input) => {
        input.value = window.location.href;
    });
}

// ===== MOUSE EFFECTS =====

function initMouseEffects() {
    const cards = document.querySelectorAll('.mini-card, .feature-card, .project-card, .price-card, .result-card, .contact-card');

    cards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const centerX = rect.width / 2;
            const centerY = rect.height / 2;

            const rotateX = (y - centerY) / 10;
            const rotateY = (centerX - x) / 10;

            // Subtle 3D effect (only on larger screens)
            if (window.innerWidth > 1024) {
                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
            }
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
        });
    });
}

// ===== SMOOTH SCROLL =====

function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href === '#') return;

            e.preventDefault();

            const target = document.querySelector(href);
            if (target) {
                const headerHeight = document.querySelector('.site-header')?.offsetHeight || 80;
                const targetPosition = target.offsetTop - headerHeight;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
}

// ===== PARALLAX EFFECT =====

function initParallax() {
    const parallaxElements = document.querySelectorAll('[data-parallax]');

    if (!parallaxElements.length) return;

    window.addEventListener('scroll', () => {
        parallaxElements.forEach(element => {
            const scrollPos = window.scrollY;
            const speed = element.dataset.parallax || '0.5';
            element.style.transform = `translateY(${scrollPos * speed}px)`;
        });
    }, { passive: true });
}

// ===== ENHANCE INTERACTIVITY =====

function enhanceInteractivity() {
    // Add ripple effect to buttons
    const buttons = document.querySelectorAll('button, .btn, .filter-btn');

    buttons.forEach(button => {
        button.addEventListener('click', function (e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;

            ripple.style.cssText = `
                position: absolute;
                width: ${size}px;
                height: ${size}px;
                background: radial-gradient(circle, rgba(255,255,255,0.4), transparent);
                border-radius: 50%;
                left: ${x}px;
                top: ${y}px;
                pointer-events: none;
                animation: ripple 600ms ease-out;
            `;

            this.appendChild(ripple);

            setTimeout(() => ripple.remove(), 600);
        });
    });

    // Add ripple animation if not exists
    if (!document.querySelector('style[data-ripple]')) {
        const style = document.createElement('style');
        style.dataset.ripple = 'true';
        style.textContent = `
            @keyframes ripple {
                from {
                    transform: scale(0);
                    opacity: 1;
                }
                to {
                    transform: scale(1);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    }

    // Add hover glow to badge elements
    const badges = document.querySelectorAll('.badge, .price-badge, .status');

    badges.forEach(badge => {
        badge.addEventListener('mouseenter', () => {
            badge.style.boxShadow = '0 0 20px rgba(108, 123, 255, 0.4)';
        });

        badge.addEventListener('mouseleave', () => {
            badge.style.boxShadow = '';
        });
    });
}

// ===== HEADER SHADOW ON SCROLL =====

window.addEventListener('scroll', () => {
    const header = document.querySelector('.site-header');
    if (header) {
        if (window.scrollY > 10) {
            header.style.borderBottomColor = 'var(--line)';
        } else {
            header.style.borderBottomColor = 'transparent';
        }
    }
}, { passive: true });

// ===== PRELOAD IMAGES =====

window.addEventListener('load', () => {
    const images = document.querySelectorAll('img[data-src]');

    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    imageObserver.unobserve(img);
                }
            });
        });

        images.forEach(img => imageObserver.observe(img));
    }
});

// ===== UTILITY: Add animation class after delay =====

function addAnimationAfterDelay(selector, animationClass, delay = 0) {
    const elements = document.querySelectorAll(selector);
    elements.forEach((element, index) => {
        setTimeout(() => {
            element.classList.add(animationClass);
        }, delay + (index * 100));
    });
}

// Export for use in other modules
window.PortfolioUtils = {
    addAnimationAfterDelay
};

// ===== SCROLL PROGRESS BAR =====

(function initScrollProgress() {
    const progressBar = document.getElementById('scrollProgress');
    if (!progressBar) return;

    window.addEventListener('scroll', () => {
        const scrollTop = window.scrollY;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const progress = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
        progressBar.style.width = progress + '%';
    }, { passive: true });
})();

// ===== COUNTER ANIMATION =====

(function initCounterAnimation() {
    const counters = document.querySelectorAll('.mini-card strong, .admin-stat-card strong, .insight-card strong');
    if (!counters.length) return;

    const animateCounter = (element) => {
        const text = element.textContent.trim();
        const match = text.match(/^([\d,]+)(\+?)$/);
        if (!match) return;

        const target = parseInt(match[1].replace(/,/g, ''), 10);
        const suffix = match[2] || '';
        if (isNaN(target) || target === 0) return;

        const duration = 1500;
        const start = performance.now();

        const step = (timestamp) => {
            const elapsed = timestamp - start;
            const progress = Math.min(elapsed / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.floor(eased * target);
            element.textContent = current.toLocaleString() + suffix;

            if (progress < 1) {
                requestAnimationFrame(step);
            }
        };

        element.textContent = '0' + suffix;
        requestAnimationFrame(step);
    };

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });

        counters.forEach((counter) => observer.observe(counter));
    }
})();

// ===== BACK TO TOP BUTTON =====

(function initBackToTop() {
    const btn = document.createElement('button');
    btn.className = 'back-to-top';
    btn.setAttribute('aria-label', 'Back to top');
    btn.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"></polyline></svg>';
    document.body.appendChild(btn);

    window.addEventListener('scroll', () => {
        if (window.scrollY > 400) {
            btn.classList.add('visible');
        } else {
            btn.classList.remove('visible');
        }
    }, { passive: true });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
})();
