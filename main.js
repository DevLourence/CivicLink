// main.js
import './style.css'

document.addEventListener('DOMContentLoaded', () => {
    // Header Scroll Effect
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Reveal on Scroll Effect
    const revealOptions = {
        threshold: 0.1,
        rootMargin: "0px 0px -100px 0px"
    };

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                revealObserver.unobserve(entry.target);
            }
        });
    }, revealOptions);

    // Dynamic Element Reveal
    document.querySelectorAll('.hero-content, .hero-visual, .service-card, .stat-item').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(40px)';
        el.style.transition = 'all 1s cubic-bezier(0.16, 1, 0.3, 1)';
        revealObserver.observe(el);
    });

    // Intersection observer style application logic
    const stylesObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, revealOptions);

    document.querySelectorAll('.hero-content, .hero-visual, .service-card, .stat-item').forEach(el => {
        stylesObserver.observe(el);
    });

    // Fetch Resolution Feed logic
    async function fetchResolutionFeed() {
        const matrixContainer = document.querySelector('.matrix-preview-grid');
        if (!matrixContainer) return;

        try {
            const apiPath = window.location.pathname.includes('/public/') ? 'api_get_complaints.php' : 'public/api_get_complaints.php';
            const response = await fetch(apiPath);
            const result = await response.json();

            if (result.success && result.data.length > 0) {
                matrixContainer.innerHTML = ''; // Clear loading message
                result.data.forEach(ticket => {
                    const card = document.createElement('div');
                    card.style.cssText = `
                        background: var(--primary-light);
                        border: 1px solid var(--glass-border);
                        padding: 2rem;
                        border-left: 4px solid var(--gold);
                        border-radius: 8px;
                        transition: var(--transition-base);
                        cursor: default;
                    `;
                    card.innerHTML = `
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1.5rem;">
                             <span style="font-family: monospace; font-size: 0.7rem; color: var(--gold);">${ticket.ticket_id}</span>
                             <span style="font-size: 0.65rem; text-transform: uppercase; background: rgba(255,255,255,0.05); padding: 0.2rem 0.6rem; border-radius: 20px; color: ${ticket.status.toLowerCase() === 'resolved' ? '#64ffda' : 'var(--gold-light)'};">${ticket.status}</span>
                        </div>
                        <p style="font-family: 'Crimson Pro'; font-size: 1.25rem; font-style: italic; color: var(--text-main); margin-bottom: 2rem;">"${ticket.description.substring(0, 100)}..."</p>
                        <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 1rem;">
                             <span style="font-size: 0.8rem; font-weight: 700; color: var(--white);">${ticket.citizen_name || 'Anonymous Citizen'}</span>
                             <span style="font-size: 0.7rem; color: var(--text-dim);">${new Date(ticket.created_at).toLocaleDateString()}</span>
                        </div>
                    `;
                    matrixContainer.appendChild(card);
                });
            } else {
                 matrixContainer.innerHTML = '<div style="padding: 2rem; background: var(--primary-light); border: 1px solid var(--glass-border); text-align: center; color: var(--text-dim);">No resolution data recorded in the public ledger yet.</div>';
            }
        } catch (error) {
            console.error("Resolution Feed Error:", error);
            matrixContainer.innerHTML = '<div style="padding: 2rem; background: var(--primary-light); border: 1px solid var(--glass-border); text-align: center; color: var(--text-dim);">Matrix Feed offline. Ensuring secure connection to Barangay data nodes...</div>';
        }
    }

    fetchResolutionFeed();

    // Subtle 3D effect on mouse move for the seal
    const sealContainer = document.querySelector('.main-seal-container');
    if (sealContainer) {
        window.addEventListener('mousemove', (e) => {
            const x = (window.innerWidth / 2 - e.pageX) / 40;
            const y = (window.innerHeight / 2 - e.pageY) / 40;
            sealContainer.style.transform = `perspective(1000px) rotateY(${x}deg) rotateX(${-y}deg)`;
        });
    }
});
