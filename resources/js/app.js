import './bootstrap';

// Mobile navigation toggle
document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('navToggle');
    const links = document.querySelector('.nav-links');
    const actions = document.querySelector('.nav-actions');

    if (toggle && links) {
        toggle.addEventListener('click', () => {
            links.classList.toggle('open');
            if (actions) actions.classList.toggle('open');
            toggle.classList.toggle('active');
        });
    }

    // Navbar background on scroll
    const nav = document.getElementById('mainNav');
    if (nav) {
        window.addEventListener('scroll', () => {
            nav.style.background = window.scrollY > 50
                ? 'rgba(7, 15, 30, 0.97)'
                : 'rgba(7, 15, 30, 0.85)';
        });
    }
});
