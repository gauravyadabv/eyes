// =========================================
// MOBILE NAVIGATION
// =========================================
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');
const navOverlay = document.getElementById('navOverlay');
const body = document.body;

function openNav() {
    navMenu.classList.add('open');
    navOverlay.classList.add('active');
    body.classList.add('nav-open');
    const icon = hamburger.querySelector('i');
    icon.classList.remove('fa-bars');
    icon.classList.add('fa-times');
}

function closeNav() {
    navMenu.classList.remove('open');
    navOverlay.classList.remove('active');
    body.classList.remove('nav-open');
    const icon = hamburger.querySelector('i');
    icon.classList.remove('fa-times');
    icon.classList.add('fa-bars');
}

if (hamburger && navMenu) {
    hamburger.addEventListener('click', () => {
        if (navMenu.classList.contains('open')) {
            closeNav();
        } else {
            openNav();
        }
    });
}

// Close on overlay click
if (navOverlay) {
    navOverlay.addEventListener('click', closeNav);
}

// Close mobile menu on link click
document.querySelectorAll('.nav-menu a').forEach(a => {
    a.addEventListener('click', () => {
        if (navMenu && navMenu.classList.contains('open')) {
            closeNav();
        }
    });
});

// Close on Escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && navMenu && navMenu.classList.contains('open')) {
        closeNav();
    }
});

// =========================================
// STICKY NAVBAR WITH SHRINK EFFECT
// =========================================
const navbar = document.querySelector('.navbar');
let lastScroll = 0;

window.addEventListener('scroll', () => {
    if (navbar) {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }
}, { passive: true });

// =========================================
// SCROLL REVEAL ANIMATIONS
// =========================================
function initScrollAnimations() {
    const elements = document.querySelectorAll(
        '.welcome-content, .welcome-image, ' +
        '.service-feature-card, .stat-box, .why-item, ' +
        '.specialty-card, .doctor-profile, ' +
        '.video-card, .blog-card, .review-card, ' +
        '.section-heading, .google-rating'
    );

    elements.forEach(el => {
        el.classList.add('animate-on-scroll');
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                // Staggered animation delay
                const siblings = entry.target.parentElement.querySelectorAll('.animate-on-scroll');
                let siblingIndex = 0;
                siblings.forEach((sib, i) => {
                    if (sib === entry.target) siblingIndex = i;
                });

                setTimeout(() => {
                    entry.target.classList.add('animated');
                }, siblingIndex * 80);

                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    elements.forEach(el => observer.observe(el));
}

// Run after DOM is fully ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initScrollAnimations);
} else {
    initScrollAnimations();
}
