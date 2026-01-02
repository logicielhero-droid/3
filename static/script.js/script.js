// Navigation mobile et animations avancées
document.addEventListener('DOMContentLoaded', function() {
    // Variables globales
    const navToggle = document.querySelector('.nav-toggle');
    const navMenu = document.querySelector('.nav-menu');
    let mouseX = 0;
    let mouseY = 0;
    let cursorVisible = true;

    // Créer un curseur personnalisé
    createCustomCursor();
    
    // Créer des particules flottantes
    createFloatingParticles();
    
    // Créer un loader animé
    createAnimatedLoader();
    
    // Ajouter des effets de typing
    addTypingEffect();
    
    // Ajouter des animations de compteur
    addCounterAnimations();
    
    // Ajouter des effets parallaxe
    addParallaxEffects();
    
    // Ajouter des animations de scroll avancées
    addAdvancedScrollAnimations();
    
    // Ajouter des micro-interactions
    addMicroInteractions();
    
    // Ajouter des animations de chargement
    addLoadingAnimations();

    function createCustomCursor() {
        const cursor = document.createElement('div');
        cursor.className = 'custom-cursor';
        cursor.innerHTML = '<div class="cursor-inner"></div><div class="cursor-outer"></div>';
        
        const style = document.createElement('style');
        style.textContent = `
            .custom-cursor {
                position: fixed;
                width: 40px;
                height: 40px;
                pointer-events: none;
                z-index: 9999;
                mix-blend-mode: difference;
                transition: transform 0.1s ease;
            }
            .cursor-inner {
                position: absolute;
                top: 50%;
                left: 50%;
                width: 8px;
                height: 8px;
                background: linear-gradient(135deg, #667eea, #764ba2);
                border-radius: 50%;
                transform: translate(-50%, -50%);
                transition: all 0.15s ease;
            }
            .cursor-outer {
                position: absolute;
                top: 50%;
                left: 50%;
                width: 40px;
                height: 40px;
                border: 2px solid rgba(102, 126, 234, 0.5);
                border-radius: 50%;
                transform: translate(-50%, -50%);
                transition: all 0.3s ease;
            }
            .custom-cursor.hover .cursor-inner {
                transform: translate(-50%, -50%) scale(2);
                background: linear-gradient(135deg, #f093fb, #f5576c);
            }
            .custom-cursor.hover .cursor-outer {
                transform: translate(-50%, -50%) scale(1.5);
                border-color: rgba(240, 147, 251, 0.8);
            }
        `;
        document.head.appendChild(style);
        document.body.appendChild(cursor);

        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
            cursor.style.left = mouseX + 'px';
            cursor.style.top = mouseY + 'px';
        });

        document.addEventListener('mousedown', () => {
            cursor.querySelector('.cursor-inner').style.transform = 'translate(-50%, -50%) scale(0.8)';
            cursor.querySelector('.cursor-outer').style.transform = 'translate(-50%, -50%) scale(0.8)';
        });

        document.addEventListener('mouseup', () => {
            cursor.querySelector('.cursor-inner').style.transform = 'translate(-50%, -50%) scale(1)';
            cursor.querySelector('.cursor-outer').style.transform = 'translate(-50%, -50%) scale(1)';
        });

        // Effet hover sur les éléments interactifs
        document.querySelectorAll('a, button, .btn, .card, input, textarea').forEach(el => {
            el.addEventListener('mouseenter', () => cursor.classList.add('hover'));
            el.addEventListener('mouseleave', () => cursor.classList.remove('hover'));
        });
    }

    function createFloatingParticles() {
        const particlesContainer = document.createElement('div');
        particlesContainer.className = 'particles-container';
        
        const style = document.createElement('style');
        style.textContent = `
            .particles-container {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                pointer-events: none;
                z-index: 1;
                overflow: hidden;
            }
            .particle {
                position: absolute;
                background: linear-gradient(135deg, rgba(102, 126, 234, 0.6), rgba(118, 75, 162, 0.6));
                border-radius: 50%;
                pointer-events: none;
                animation: float 15s infinite linear;
            }
            @keyframes float {
                0% {
                    transform: translateY(100vh) rotate(0deg);
                    opacity: 0;
                }
                10% {
                    opacity: 1;
                }
                90% {
                    opacity: 1;
                }
                100% {
                    transform: translateY(-100vh) rotate(720deg);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
        document.body.appendChild(particlesContainer);

        // Créer des particules
        for (let i = 0; i < 20; i++) {
            setTimeout(() => {
                const particle = document.createElement('div');
                particle.className = 'particle';
                const size = Math.random() * 6 + 2;
                particle.style.width = size + 'px';
                particle.style.height = size + 'px';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 15 + 's';
                particle.style.animationDuration = (Math.random() * 10 + 15) + 's';
                particlesContainer.appendChild(particle);
            }, i * 500);
        }
    }

    function createAnimatedLoader() {
        const loader = document.createElement('div');
        loader.className = 'page-loader';
        loader.innerHTML = `
            <div class="loader-content">
                <div class="loader-logo">
                    <div class="music-notes">
                        <span class="note">♪</span>
                        <span class="note">♫</span>
                        <span class="note">♬</span>
                    </div>
                </div>
                <div class="loader-text">Chargement...</div>
                <div class="loader-progress">
                    <div class="progress-bar"></div>
                </div>
            </div>
        `;
        
        const style = document.createElement('style');
        style.textContent = `
            .page-loader {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #7e22ce 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 10000;
                transition: opacity 0.5s ease;
            }
            .loader-content {
                text-align: center;
                color: white;
            }
            .music-notes {
                display: flex;
                justify-content: center;
                gap: 10px;
                margin-bottom: 20px;
            }
            .note {
                font-size: 2rem;
                animation: bounce 1s infinite;
                animation-delay: calc(var(--i) * 0.2s);
            }
            .note:nth-child(1) { --i: 0; }
            .note:nth-child(2) { --i: 1; }
            .note:nth-child(3) { --i: 2; }
            @keyframes bounce {
                0%, 80%, 100% { transform: translateY(0); }
                40% { transform: translateY(-20px); }
            }
            .loader-text {
                font-size: 1.2rem;
                margin-bottom: 20px;
                font-weight: 600;
            }
            .loader-progress {
                width: 200px;
                height: 4px;
                background: rgba(255, 255, 255, 0.2);
                border-radius: 2px;
                overflow: hidden;
            }
            .progress-bar {
                height: 100%;
                background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
                border-radius: 2px;
                animation: loading 2s ease-in-out;
            }
            @keyframes loading {
                0% { width: 0%; }
                100% { width: 100%; }
            }
        `;
        document.head.appendChild(style);
        document.body.appendChild(loader);

        // Simuler le chargement
        setTimeout(() => {
            loader.style.opacity = '0';
            setTimeout(() => {
                loader.remove();
            }, 500);
        }, 2000);
    }

    function addTypingEffect() {
        const heroTitle = document.querySelector('.hero h1');
        if (heroTitle) {
            const text = heroTitle.textContent;
            heroTitle.textContent = '';
            heroTitle.style.opacity = '1';
            
            let i = 0;
            const typeInterval = setInterval(() => {
                if (i < text.length) {
                    heroTitle.textContent += text.charAt(i);
                    i++;
                } else {
                    clearInterval(typeInterval);
                    // Ajouter l'effet de clignotement
                    heroTitle.style.animation = 'blink 0.5s ease-in-out 3';
                }
            }, 100);
            
            // Ajouter le style pour l'effet de clignotement
            const style = document.createElement('style');
            style.textContent = `
                @keyframes blink {
                    0%, 50%, 100% { opacity: 1; }
                    25%, 75% { opacity: 0.5; }
                }
            `;
            document.head.appendChild(style);
        }
    }

    function addCounterAnimations() {
        const counters = [
            { selector: '.artistes-count', end: 50, suffix: ' Artistes' },
            { selector: '.actualites-count', end: 100, suffix: ' Actualités' },
            { selector: '.programmes-count', end: 25, suffix: ' Programmes' },
            { selector: '.nominations-count', end: 15, suffix: ' Nominations' }
        ];

        counters.forEach(counter => {
            const element = document.querySelector(counter.selector);
            if (element) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            animateCounter(element, 0, counter.end, 2000, counter.suffix);
                            observer.unobserve(element);
                        }
                    });
                });
                observer.observe(element);
            }
        });
    }

    function animateCounter(element, start, end, duration, suffix) {
        let current = start;
        const increment = (end - start) / (duration / 16);
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= end) {
                current = end;
                clearInterval(timer);
            }
            element.textContent = Math.floor(current) + suffix;
        }, 16);
    }

    function addParallaxEffects() {
        const parallaxElements = document.querySelectorAll('.hero, .section');
        
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            
            parallaxElements.forEach((element, index) => {
                const speed = 0.5 + (index * 0.1);
                const yPos = -(scrolled * speed);
                element.style.transform = `translateY(${yPos}px)`;
            });
        });
    }

    function addAdvancedScrollAnimations() {
        const elements = document.querySelectorAll('.section, .card, .artiste-card, .actualite-card, .programme-card, .nomination-card');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                        entry.target.classList.add('animate-in');
                    }, index * 100);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        elements.forEach(element => {
            element.style.opacity = '0';
            element.style.transform = 'translateY(50px)';
            element.style.transition = 'all 0.8s cubic-bezier(0.4, 0, 0.2, 1)';
            observer.observe(element);
        });

        // Ajouter les styles pour les animations
        const style = document.createElement('style');
        style.textContent = `
            .animate-in {
                animation: slideInUp 0.8s ease-out;
            }
            @keyframes slideInUp {
                from {
                    opacity: 0;
                    transform: translateY(50px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        `;
        document.head.appendChild(style);
    }

    function addMicroInteractions() {
        // Effet de ripple sur les boutons
        document.querySelectorAll('.btn, button').forEach(button => {
            button.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                ripple.className = 'ripple';
                
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                
                this.appendChild(ripple);
                
                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // Ajouter les styles pour les ripples
        const style = document.createElement('style');
        style.textContent = `
            .btn, button {
                position: relative;
                overflow: hidden;
            }
            .ripple {
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.5);
                transform: scale(0);
                animation: ripple 0.6s ease-out;
                pointer-events: none;
            }
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);

        // Effet de tilt sur les cartes
        document.querySelectorAll('.card, .artiste-card, .actualite-card, .programme-card, .nomination-card').forEach(card => {
            card.addEventListener('mousemove', function(e) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 10;
                const rotateY = (centerX - x) / 10;
                
                this.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(10px)`;
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateZ(0)';
            });
        });
    }

    function addLoadingAnimations() {
        // Animation de chargement pour les images
        document.querySelectorAll('img').forEach(img => {
            img.addEventListener('load', function() {
                this.style.animation = 'fadeIn 0.5s ease-in';
            });
        });

        // Ajouter le style pour le fadeIn
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
        `;
        document.head.appendChild(style);
    }
    // Navigation mobile existante
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            
            // Animation du menu hamburger avec effets améliorés
            const bars = document.querySelectorAll('.bar');
            bars.forEach((bar, index) => {
                if (navMenu.classList.contains('active')) {
                    if (index === 0) bar.style.transform = 'rotate(-45deg) translate(-5px, 6px)';
                    if (index === 1) bar.style.opacity = '0';
                    if (index === 2) bar.style.transform = 'rotate(45deg) translate(-5px, -6px)';
                } else {
                    bar.style.transform = 'none';
                    bar.style.opacity = '1';
                }
            });
            
            // Ajouter l'effet de vibration
            if (navMenu.classList.contains('active')) {
                navToggle.style.animation = 'shake 0.3s ease-in-out';
                setTimeout(() => {
                    navToggle.style.animation = '';
                }, 300);
            }
        });

        // Fermer le menu quand on clique sur un lien
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
                const bars = document.querySelectorAll('.bar');
                bars.forEach(bar => {
                    bar.style.transform = 'none';
                    bar.style.opacity = '1';
                });
            });
        });
    }

    // Ajouter l'animation de shake
    const shakeStyle = document.createElement('style');
    shakeStyle.textContent = `
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
    `;
    document.head.appendChild(shakeStyle);

    // Smooth scrolling avec easing amélioré
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                const startPosition = window.pageYOffset;
                const targetPosition = target.offsetTop - 80;
                const distance = targetPosition - startPosition;
                const duration = 1000;
                let start = null;
                
                function easeInOutCubic(t) {
                    return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
                }
                
                function animateScroll(currentTime) {
                    if (start === null) start = currentTime;
                    const timeElapsed = currentTime - start;
                    const progress = Math.min(timeElapsed / duration, 1);
                    const easeProgress = easeInOutCubic(progress);
                    
                    window.scrollTo(0, startPosition + distance * easeProgress);
                    
                    if (timeElapsed < duration) {
                        requestAnimationFrame(animateScroll);
                    }
                }
                
                requestAnimationFrame(animateScroll);
            }
        });
    });

    // Header scroll effect avec animations améliorées
    let lastScrollY = window.scrollY;
    let ticking = false;

    function updateHeader() {
        const navbar = document.querySelector('.navbar');
        const scrollY = window.scrollY;
        
        if (navbar) {
            if (scrollY > 100) {
                navbar.style.background = 'linear-gradient(135deg, rgba(102, 126, 234, 0.95) 0%, rgba(118, 75, 162, 0.95) 100%)';
                navbar.style.backdropFilter = 'blur(20px)';
                navbar.style.boxShadow = '0 10px 30px rgba(0, 0, 0, 0.3)';
                navbar.style.transform = 'translateY(0)';
                
                // Cacher la navbar si on scroll vers le bas
                if (scrollY > lastScrollY && scrollY > 300) {
                    navbar.style.transform = 'translateY(-100%)';
                } else {
                    navbar.style.transform = 'translateY(0)';
                }
            } else {
                navbar.style.background = 'var(--glass-bg)';
                navbar.style.backdropFilter = 'blur(20px)';
                navbar.style.boxShadow = 'var(--shadow-soft)';
                navbar.style.transform = 'translateY(0)';
            }
        }
        
        lastScrollY = scrollY;
        ticking = false;
    }

    function requestTick() {
        if (!ticking) {
            requestAnimationFrame(updateHeader);
            ticking = true;
        }
    }

    window.addEventListener('scroll', requestTick);

    // Animation au scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observer les sections
    document.querySelectorAll('.section').forEach(section => {
        section.style.opacity = '0';
        section.style.transform = 'translateY(30px)';
        section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(section);
    });

    // Système de notification avec animations améliorées
    function showNotification(message, type = 'info', duration = 5000) {
        // Créer l'élément de notification
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.innerHTML = `
            <div class="notification-icon">
                ${type === 'success' ? '✓' : type === 'error' ? '✗' : 'ℹ'}
            </div>
            <div class="notification-content">
                <div class="notification-message">${message}</div>
                <div class="notification-progress"></div>
            </div>
            <button class="notification-close">×</button>
        `;
        
        // Style de la notification
        const notificationStyle = document.createElement('style');
        notificationStyle.textContent = `
            .notification {
                position: fixed;
                top: 100px;
                right: 20px;
                min-width: 300px;
                max-width: 400px;
                padding: 0;
                border-radius: 12px;
                color: white;
                font-weight: 500;
                z-index: 10000;
                transform: translateX(120%);
                transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
                backdrop-filter: blur(10px);
                overflow: hidden;
            }
            .notification.show {
                transform: translateX(0);
            }
            .notification.hide {
                transform: translateX(120%);
                opacity: 0;
            }
            .notification-icon {
                position: absolute;
                top: 15px;
                left: 15px;
                width: 24px;
                height: 24px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: bold;
                font-size: 14px;
            }
            .notification-content {
                padding: 15px 15px 15px 50px;
            }
            .notification-message {
                margin-bottom: 8px;
                line-height: 1.4;
            }
            .notification-progress {
                height: 3px;
                background: rgba(255, 255, 255, 0.3);
                border-radius: 0 0 12px 12px;
                overflow: hidden;
                margin: 0 -15px -15px -50px;
            }
            .notification-progress::after {
                content: '';
                display: block;
                height: 100%;
                background: rgba(255, 255, 255, 0.8);
                animation: progress ${duration}ms linear;
            }
            .notification-close {
                position: absolute;
                top: 10px;
                right: 10px;
                background: none;
                border: none;
                color: white;
                    font-size: 20px;
                cursor: pointer;
                opacity: 0.7;
                transition: opacity 0.3s;
            }
            .notification-close:hover {
                opacity: 1;
            }
            @keyframes progress {
                from { width: 100%; }
                to { width: 0%; }
            }
        `;
        
        if (!document.querySelector('#notification-styles')) {
            notificationStyle.id = 'notification-styles';
            document.head.appendChild(notificationStyle);
        }

        // Couleur selon le type
        const colors = {
            success: 'linear-gradient(135deg, #28a745, #20c997)',
            error: 'linear-gradient(135deg, #dc3545, #c82333)',
            info: 'linear-gradient(135deg, #667eea, #764ba2)'
        };
        
        notification.style.background = colors[type] || colors.info;
        notification.querySelector('.notification-icon').style.background = 'rgba(255, 255, 255, 0.2)';

        document.body.appendChild(notification);

        // Animation d'entrée
        setTimeout(() => {
            notification.classList.add('show');
        }, 100);

        // Bouton de fermeture
        notification.querySelector('.notification-close').addEventListener('click', () => {
            notification.classList.add('hide');
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 400);
        });

        // Auto-suppression
        setTimeout(() => {
            notification.classList.add('hide');
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 400);
        }, duration);
    }

    // Charger les données depuis l'API
    async function loadArtistes() {
        try {
            const response = await fetch('/api/artistes');
            const artistes = await response.json();
            
            const artistesGrid = document.querySelector('#artistesGrid');
            const filtersContainer = document.querySelector('#genreFilters');

            if (artistesGrid) {
                // Fonction de rendu interne
                const renderArtistesList = (list) => {
                    artistesGrid.innerHTML = '';
                    
                    // Ajouter un compteur d'artistes
                    const counter = document.createElement('div');
                    counter.className = 'artistes-count';
                    counter.textContent = '0 Artistes';
                    artistesGrid.appendChild(counter);
                    
                    // Animer le compteur
                    setTimeout(() => {
                        animateCounter(counter, 0, list.length, 1500, ' Artistes');
                    }, 500);
                    
                    if (list.length === 0) {
                        const emptyMsg = document.createElement('p');
                        emptyMsg.style.textAlign = 'center';
                        emptyMsg.style.gridColumn = '1 / -1';
                        emptyMsg.style.padding = '2rem';
                        emptyMsg.textContent = 'Aucun artiste trouvé pour ce genre.';
                        artistesGrid.appendChild(emptyMsg);
                        return;
                    }

                    list.forEach((artiste, index) => {
                        const card = document.createElement('div');
                        card.className = 'artiste-card';
                        card.style.animationDelay = `${index * 0.1}s`;
                        card.innerHTML = `
                            <div class="artiste-image">
                                ${artiste.image_url ? `<img src="${artiste.image_url}" alt="${artiste.nom}" loading="lazy">` : '<div class="image-placeholder"><i class="fas fa-music"></i></div>'}
                                <div class="image-overlay">
                                    <div class="genre-badge">${artiste.genre || 'Artiste'}</div>
                                    <div class="play-button">
                                        <i class="fas fa-play"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="artiste-info">
                                <div class="artist-header">
                                    <h3>${artiste.nom}</h3>
                                    <div class="artist-stats">
                                        <span class="stat-item">
                                            <i class="fas fa-music"></i>
                                            <span>${Math.floor(Math.random() * 50) + 10}</span>
                                        </span>
                                        <span class="stat-item">
                                            <i class="fas fa-heart"></i>
                                            <span>${Math.floor(Math.random() * 1000) + 100}</span>
                                        </span>
                                    </div>
                                </div>
                                <p class="artist-description">${artiste.description || 'Artiste talentueux du label'}</p>
                                ${artiste.biographie ? `<p class="artist-bio">${artiste.biographie.substring(0, 100)}${artiste.biographie.length > 100 ? '...' : ''}</p>` : ''}
                                <div class="artiste-actions">
                                    <button class="btn btn-primary btn-sm" onclick="showNotification('Profil de ${artiste.nom} bientôt disponible!', 'info')">
                                        <i class="fas fa-user"></i> Profil
                                    </button>
                                    <div class="artiste-social">
                                        ${artiste.instagram ? `<a href="https://instagram.com/${artiste.instagram.replace('@', '')}" target="_blank" class="social-link"><i class="fab fa-instagram"></i></a>` : ''}
                                        ${artiste.twitter ? `<a href="https://twitter.com/${artiste.twitter.replace('@', '')}" target="_blank" class="social-link"><i class="fab fa-twitter"></i></a>` : ''}
                                        ${artiste.youtube ? `<a href="https://youtube.com/${artiste.youtube}" target="_blank" class="social-link"><i class="fab fa-youtube"></i></a>` : ''}
                                        ${!artiste.instagram && !artiste.twitter && !artiste.youtube ? '<span class="no-social">Pas de réseaux sociaux</span>' : ''}
                                    </div>
                                </div>
                            </div>
                        `;
                        artistesGrid.appendChild(card);
                        
                        // Ajouter l'animation d'entrée
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        }, index * 100);
                    });
                };

                // Générer les filtres
                if (filtersContainer) {
                    const genres = ['Tous', ...new Set(artistes.map(a => a.genre))];
                    filtersContainer.innerHTML = '';
                    
                    genres.forEach(genre => {
                        const btn = document.createElement('button');
                        btn.className = `filter-btn ${genre === 'Tous' ? 'active' : ''}`;
                        btn.textContent = genre;
                        
                        btn.addEventListener('click', () => {
                            // Gestion de la classe active
                            filtersContainer.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                            btn.classList.add('active');
                            
                            // Filtrage
                            const filteredArtistes = genre === 'Tous' 
                                ? artistes 
                                : artistes.filter(a => a.genre === genre);
                            
                            renderArtistesList(filteredArtistes);
                        });
                        
                        filtersContainer.appendChild(btn);
                    });
                }

                // Affichage initial
                renderArtistesList(artistes);
            }
        } catch (error) {
            console.error('Erreur lors du chargement des artistes:', error);
            showNotification('Erreur lors du chargement des artistes', 'error');
        }
    }

    async function loadEquipes() {
        try {
            const response = await fetch('/api/equipes');
            const equipes = await response.json();
            
            const equipesContent = document.querySelector('#equipesContent');
            const teamGrid = document.querySelector('#teamGrid');
            
            if (equipesContent) {
                equipesContent.innerHTML = '';
                
                // Grouper par rôle
                const roles = {};
                equipes.forEach(equipe => {
                    if (!roles[equipe.role]) {
                        roles[equipe.role] = [];
                    }
                    roles[equipe.role].push(equipe);
                });
                
                Object.keys(roles).forEach(role => {
                    const section = document.createElement('div');
                    section.className = 'equipe-section';
                    section.innerHTML = `
                        <h3>${role}</h3>
                        <div class="equipe-list">
                            ${roles[role].map(membre => `
                                <div class="equipe-item">
                                    <h4>${membre.nom}</h4>
                                    <p>${membre.description || ''}</p>
                                    ${membre.email ? `<p><i class="fas fa-envelope"></i> ${membre.email}</p>` : ''}
                                    ${membre.telephone ? `<p><i class="fas fa-phone"></i> ${membre.telephone}</p>` : ''}
                                </div>
                            `).join('')}
                        </div>
                    `;
                    equipesContent.appendChild(section);
                });
            }
            
            if (teamGrid) {
                teamGrid.innerHTML = '';
                equipes.slice(0, 2).forEach(membre => {
                    const member = document.createElement('div');
                    member.className = 'team-member';
                    member.innerHTML = `
                        <h4>${membre.role}</h4>
                        <p>${membre.nom}</p>
                    `;
                    teamGrid.appendChild(member);
                });
            }
        } catch (error) {
            console.error('Erreur lors du chargement des équipes:', error);
        }
    }

    async function loadActualites() {
        try {
            const response = await fetch('/api/actualites');
            const actualites = await response.json();
            
            const actualitesGrid = document.querySelector('#actualitesGrid');
            if (actualitesGrid) {
                actualitesGrid.innerHTML = '';
                
                // Ajouter un compteur d'actualités
                const counter = document.createElement('div');
                counter.className = 'actualites-count';
                counter.textContent = '0 Actualités';
                actualitesGrid.appendChild(counter);
                
                // Animer le compteur
                setTimeout(() => {
                    animateCounter(counter, 0, actualites.length, 1500, ' Actualités');
                }, 500);
                
                actualites.forEach((actualite, index) => {
                    const card = document.createElement('div');
                    card.className = 'actualite-card';
                    card.style.animationDelay = `${index * 0.1}s`;
                    card.innerHTML = `
                        <div class="actualite-image">
                            ${actualite.image_url ? `<img src="${actualite.image_url}" alt="${actualite.titre}" loading="lazy">` : '<div class="image-placeholder"><i class="fas fa-newspaper"></i></div>'}
                            <div class="image-overlay">
                                <span class="date-badge">${new Date(actualite.date_creation || Date.now()).toLocaleDateString('fr-FR')}</span>
                            </div>
                        </div>
                        <div class="actualite-content">
                            <div class="content-header">
                                <h3>${actualite.titre}</h3>
                                <div class="content-meta">
                                    <span class="category-tag">${actualite.categorie || 'Actualité'}</span>
                                    <span class="read-time">${Math.ceil(actualite.contenu.length / 500)} min de lecture</span>
                                </div>
                            </div>
                            <p>${actualite.contenu.substring(0, 150)}${actualite.contenu.length > 150 ? '...' : ''}</p>
                            <div class="content-footer">
                                <a href="#" class="btn btn-primary btn-sm" onclick="showNotification('Article complet bientôt disponible!', 'info')">Lire plus</a>
                                <div class="social-share">
                                    <button class="share-btn" onclick="shareArticle('${actualite.titre}', window.location.href)"><i class="fas fa-share-alt"></i></button>
                                </div>
                            </div>
                        </div>
                    `;
                    actualitesGrid.appendChild(card);
                    
                    // Ajouter l'animation d'entrée
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, index * 100);
                });
            }
        } catch (error) {
            console.error('Erreur lors du chargement des actualités:', error);
            showNotification('Erreur lors du chargement des actualités', 'error');
        }
    }

    async function loadProgrammes() {
        try {
            const response = await fetch('/api/programmes');
            const programmes = await response.json();
            
            const programmesGrid = document.querySelector('#programmesGrid');
            if (programmesGrid) {
                programmesGrid.innerHTML = '';
                
                // Ajouter un compteur de programmes
                const counter = document.createElement('div');
                counter.className = 'programmes-count';
                counter.textContent = '0 Programmes';
                programmesGrid.appendChild(counter);
                
                // Animer le compteur
                setTimeout(() => {
                    animateCounter(counter, 0, programmes.length, 1500, ' Programmes');
                }, 500);
                
                programmes.forEach((programme, index) => {
                    const card = document.createElement('div');
                    card.className = 'programme-card';
                    card.style.animationDelay = `${index * 0.1}s`;
                    
                    const eventDate = new Date(programme.date_evenement);
                    const isUpcoming = eventDate > new Date();
                    const isPast = eventDate < new Date();
                    
                    card.innerHTML = `
                        <div class="programme-affiche">
                            ${programme.affiche_url ? `<img src="${programme.affiche_url}" alt="${programme.titre}" loading="lazy">` : `<div class="affiche-placeholder"><i class="fas fa-calendar"></i><p>${programme.titre}</p></div>`}
                            <div class="affiche-overlay">
                                <div class="status-badge ${isUpcoming ? 'upcoming' : isPast ? 'past' : 'live'}">
                                    ${isUpcoming ? 'À Venir' : isPast ? 'Terminé' : 'En Direct'}
                                </div>
                            </div>
                        </div>
                        <div class="programme-info">
                            <div class="info-header">
                                <h3>${programme.titre}</h3>
                                <div class="event-date">
                                    <i class="fas fa-calendar"></i>
                                    <span>${eventDate.toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}</span>
                                </div>
                            </div>
                            <p>${programme.description}</p>
                            ${programme.lieu ? `
                                <div class="location-info">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>${programme.lieu}</span>
                                </div>
                            ` : ''}
                            <div class="programme-actions">
                                ${isUpcoming ? `
                                    <button class="btn btn-primary" onclick="showNotification('Inscription ouverte bientôt!', 'info')">
                                        <i class="fas fa-ticket-alt"></i> Réserver
                                    </button>
                                ` : ''}
                                <button class="btn btn-secondary" onclick="shareEvent('${programme.titre}', '${programme.lieu}', '${eventDate.toLocaleDateString('fr-FR')}')">
                                    <i class="fas fa-share"></i> Partager
                                </button>
                            </div>
                        </div>
                    `;
                    programmesGrid.appendChild(card);
                    
                    // Ajouter l'animation d'entrée
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, index * 100);
                });
            }
        } catch (error) {
            console.error('Erreur lors du chargement des programmes:', error);
            showNotification('Erreur lors du chargement des programmes', 'error');
        }
    }

    async function loadNominations() {
        try {
            const response = await fetch('/api/nominations');
            const nominations = await response.json();
            
            const nominationsContent = document.querySelector('#nominationsContent');
            if (nominationsContent) {
                nominationsContent.innerHTML = '';
                
                // Ajouter un compteur de nominations
                const counter = document.createElement('div');
                counter.className = 'nominations-count';
                counter.textContent = '0 Nominations';
                nominationsContent.appendChild(counter);
                
                // Animer le compteur
                setTimeout(() => {
                    animateCounter(counter, 0, nominations.length, 1500, ' Nominations');
                }, 500);
                
                nominations.forEach((nomination, index) => {
                    const card = document.createElement('div');
                    card.className = 'nomination-card';
                    card.style.animationDelay = `${index * 0.1}s`;
                    
                    // Simuler des votes
                    const totalVotes = Math.floor(Math.random() * 500) + 100;
                    const userVotes = Math.floor(Math.random() * totalVotes);
                    const votePercentage = Math.round((userVotes / totalVotes) * 100);
                    
                    card.innerHTML = `
                        <div class="nomination-header">
                            <div class="artist-info">
                                <div class="artist-avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="artist-details">
                                    <h3>${nomination.artiste_nom}</h3>
                                    <p class="category-name">${nomination.categorie}</p>
                                </div>
                            </div>
                            <div class="vote-status">
                                <div class="vote-count">
                                    <span class="vote-number">${userVotes}</span>
                                    <span class="vote-label">votes</span>
                                </div>
                            </div>
                        </div>
                        <div class="nomination-content">
                            <p class="nomination-description">${nomination.description || 'Cet artiste a été nominé pour son talent exceptionnel et sa contribution à la musique.'}</p>
                            <div class="vote-progress">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: ${votePercentage}%"></div>
                                </div>
                                <span class="vote-percentage">${votePercentage}%</span>
                            </div>
                        </div>
                        <div class="nomination-actions">
                            ${nomination.lien_vote ? `
                                <a href="${nomination.lien_vote}" class="vote-btn" target="_blank">
                                    <i class="fas fa-vote-yea"></i> Voter
                                </a>
                            ` : `
                                <button class="vote-btn" data-nomination-id="${nomination.id}" onclick="handleVoteClick(this)">
                                    <i class="fas fa-heart"></i> Voter
                                </button>
                            `}
                            <button class="share-btn" onclick="shareNomination('${nomination.artiste_nom}', '${nomination.categorie}')">
                                <i class="fas fa-share-alt"></i>
                            </button>
                        </div>
                    `;
                    nominationsContent.appendChild(card);
                    
                    // Ajouter l'animation d'entrée
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, index * 100);
                });
                
                // Ajouter les événements de vote
                document.querySelectorAll('.vote-btn').forEach(btn => {
                    if (!btn.href) {
                        btn.addEventListener('click', handleVote);
                    }
                });
            }
        } catch (error) {
            console.error('Erreur lors du chargement des nominations:', error);
            showNotification('Erreur lors du chargement des nominations', 'error');
        }
    }

    // Gestionnaire de vote
    async function handleVote(e) {
        e.preventDefault();
        
        const nominationId = this.dataset.nominationId;
        if (!nominationId) {
            // Si c'est un lien externe, ouvrir dans un nouvel onglet
            if (this.href) {
                window.open(this.href, '_blank');
            }
            return;
        }
        
        const email = prompt('Veuillez entrer votre adresse email pour voter:');
        if (!email) return;
        
        try {
            const response = await fetch('/api/vote', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    nomination_id: nominationId,
                    email: email
                })
            });
            
            const result = await response.json();
            
            if (response.ok) {
                showNotification('Vote enregistré avec succès!', 'success');
                this.textContent = 'Déjà voté';
                this.style.background = '#6c757d';
                this.style.cursor = 'not-allowed';
                this.disabled = true;
                this.onclick = null;
            } else {
                showNotification(result.error || 'Erreur lors du vote', 'error');
            }
        } catch (error) {
            console.error('Erreur lors du vote:', error);
            showNotification('Erreur lors du vote', 'error');
        }
    }

    // Formulaire de contact
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Récupérer les données du formulaire
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            
            // Validation simple
            if (!data.nom || !data.prenom || !data.email || !data.telephone) {
                showNotification('Veuillez remplir tous les champs obligatoires', 'error');
                return;
            }

            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(data.email)) {
                showNotification('Veuillez entrer une adresse email valide', 'error');
                return;
            }

            // Phone validation (simple)
            const phoneRegex = /^[\d\s\+\-\(\)]+$/;
            if (!phoneRegex.test(data.telephone)) {
                showNotification('Veuillez entrer un numéro de téléphone valide', 'error');
                return;
            }

            try {
                const response = await fetch('/api/contact', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (response.ok) {
                    showNotification('Message envoyé avec succès! Nous vous contacterons bientôt.', 'success');
                    this.reset();
                } else {
                    showNotification(result.error || 'Erreur lors de l\'envoi du message', 'error');
                }
            } catch (error) {
                console.error('Erreur lors de l\'envoi du message:', error);
                showNotification('Erreur lors de l\'envoi du message', 'error');
            }
        });
    }

    // Formulaire d'inscription
    const inscriptionForm = document.getElementById('inscriptionForm');
    if (inscriptionForm) {
        inscriptionForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            
            if (!data.nomArtiste || !data.emailArtiste) {
                showNotification('Veuillez remplir tous les champs', 'error');
                return;
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(data.emailArtiste)) {
                showNotification('Veuillez entrer une adresse email valide', 'error');
                return;
            }

            try {
                const response = await fetch('/api/inscription', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        nom_artiste: data.nomArtiste,
                        email: data.emailArtiste
                    })
                });
                
                const result = await response.json();
                
                if (response.ok) {
                    showNotification('Inscription réussie! Bienvenue dans notre label.', 'success');
                    this.reset();
                } else {
                    showNotification(result.error || 'Erreur lors de l\'inscription', 'error');
                }
            } catch (error) {
                console.error('Erreur lors de l\'inscription:', error);
                showNotification('Erreur lors de l\'inscription', 'error');
            }
        });
    }

    // Animation des cartes au survol
    document.addEventListener('mouseover', function(e) {
        const card = e.target.closest('.artiste-card, .actualite-card, .programme-card, .nomination-card');
        if (card) {
            card.style.transform = 'translateY(-10px) scale(1.02)';
        }
    });

    document.addEventListener('mouseout', function(e) {
        const card = e.target.closest('.artiste-card, .actualite-card, .programme-card, .nomination-card');
        if (card) {
            card.style.transform = 'translateY(0) scale(1)';
        }
    });

    // Lazy loading pour les images (quand vous en ajouterez)
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // Charger toutes les données au chargement de la page
    loadArtistes();
    loadEquipes();
    loadActualites();
    loadProgrammes();
    loadNominations();

    console.log('Site du label de musique chargé avec succès!');

    // Ajouter les styles pour les nouveaux éléments
    const enhancedStyles = document.createElement('style');
    enhancedStyles.textContent = `
        /* Compteurs animés */
        .artistes-count, .actualites-count, .programmes-count, .nominations-count {
            text-align: center;
            font-size: 2rem;
            font-weight: 800;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 2rem 0;
            padding: 1rem;
            border-radius: 15px;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
        }

        /* Image placeholders */
        .image-placeholder, .affiche-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: var(--dark-gradient);
            color: white;
            font-size: 3rem;
        }

        .affiche-placeholder p {
            font-size: 1rem;
            margin-top: 1rem;
            text-align: center;
            padding: 0 1rem;
        }

        /* Overlays */
        .image-overlay, .affiche-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, transparent 0%, rgba(0, 0, 0, 0.7) 100%);
            display: flex;
            align-items: flex-end;
            padding: 1rem;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .artiste-card:hover .image-overlay,
        .actualite-card:hover .image-overlay,
        .programme-card:hover .affiche-overlay {
            opacity: 1;
        }

        /* Badges */
        .genre-badge, .date-badge, .category-tag, .status-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .genre-badge {
            background: var(--accent-gradient);
            color: white;
        }

        .date-badge {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            backdrop-filter: blur(10px);
        }

        .category-tag {
            background: var(--secondary-gradient);
            color: white;
        }

        .status-badge {
            background: var(--primary-gradient);
            color: white;
        }

        .status-badge.upcoming {
            background: linear-gradient(135deg, #28a745, #20c997);
        }

        .status-badge.past {
            background: linear-gradient(135deg, #6c757d, #5a6268);
        }

        .status-badge.live {
            background: linear-gradient(135deg, #dc3545, #c82333);
            animation: pulse 2s infinite;
        }

        /* Play button */
        .play-button {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .artiste-card:hover .play-button {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1.1);
        }

        .play-button i {
            color: var(--primary-gradient);
            font-size: 1.5rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Artist stats */
        .artist-stats {
            display: flex;
            gap: 1rem;
            margin-top: 0.5rem;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        .stat-item i {
            color: var(--accent-gradient);
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Content headers */
        .content-header, .info-header, .artist-header {
            margin-bottom: 1rem;
        }

        .content-meta {
            display: flex;
            gap: 1rem;
            margin-top: 0.5rem;
        }

        .read-time {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        /* Content footer */
        .content-footer, .artiste-actions, .programme-actions, .nomination-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
        }

        .social-share, .artiste-social {
            display: flex;
            gap: 0.5rem;
        }

        .social-link {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-primary);
            text-decoration: none;
            transition: var(--transition-smooth);
        }

        .social-link:hover {
            transform: translateY(-3px);
            background: var(--accent-gradient);
            color: white;
        }

        .no-social {
            color: var(--text-secondary);
            font-size: 0.8rem;
            font-style: italic;
        }

        /* Event details */
        .event-date, .location-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .event-date i, .location-info i {
            color: var(--accent-gradient);
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Nomination cards */
        .nomination-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .artist-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .artist-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--accent-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .category-name {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-top: 0.2rem;
        }

        .vote-status {
            text-align: right;
        }

        .vote-count {
            text-align: center;
        }

        .vote-number {
            display: block;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .vote-label {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .vote-progress {
            margin-top: 1rem;
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 0.5rem;
        }

        .progress-fill {
            height: 100%;
            background: var(--accent-gradient);
            border-radius: 4px;
            transition: width 1s ease;
        }

        .vote-percentage {
            font-size: 0.9rem;
            color: var(--text-secondary);
            font-weight: 600;
        }

        /* Share buttons */
        .share-btn {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-primary);
            cursor: pointer;
            transition: var(--transition-smooth);
        }

        .share-btn:hover {
            transform: translateY(-3px);
            background: var(--secondary-gradient);
            color: white;
        }

        /* Button sizes */
        .btn-sm {
            padding: 8px 20px;
            font-size: 0.8rem;
        }

        /* Animations */
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* Responsive pour les nouvelles cartes */
        @media (max-width: 768px) {
            .content-footer, .artiste-actions, .programme-actions, .nomination-actions {
                flex-direction: column;
                gap: 1rem;
            }

            .content-meta {
                flex-direction: column;
                gap: 0.5rem;
            }

            .nomination-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .artist-info {
                justify-content: center;
            }
        }
    `;
    
    if (!document.querySelector('#enhanced-styles')) {
        enhancedStyles.id = 'enhanced-styles';
        document.head.appendChild(enhancedStyles);
    }

    // Fonctions utilitaires améliorées
    function shareArticle(title, url) {
        if (navigator.share) {
            navigator.share({
                title: title,
                url: url,
                text: `Découvrez cet article sur notre label de musique!`
            }).catch(err => console.log('Erreur de partage:', err));
        } else {
            showNotification('Lien copié dans le presse-papiers!', 'success');
            navigator.clipboard.writeText(url);
        }
    }

    function shareEvent(title, location, date) {
        const text = `Rejoignez-nous pour "${title}" le ${date} à ${location}!`;
        if (navigator.share) {
            navigator.share({
                title: title,
                text: text,
                url: window.location.href
            }).catch(err => console.log('Erreur de partage:', err));
        } else {
            showNotification('Informations de l\'événement copiées!', 'success');
            navigator.clipboard.writeText(text);
        }
    }

    function shareNomination(artist, category) {
        const text = `Votez pour ${artist} dans la catégorie ${category}!`;
        if (navigator.share) {
            navigator.share({
                title: `Vote pour ${artist}`,
                text: text,
                url: window.location.href
            }).catch(err => console.log('Erreur de partage:', err));
        } else {
            showNotification('Lien de nomination copié!', 'success');
            navigator.clipboard.writeText(text);
        }
    }

    function handleVoteClick(button) {
        const email = prompt('Veuillez entrer votre adresse email pour voter:');
        if (!email) return;
        
        // Animation du bouton
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Vote en cours...';
        button.disabled = true;
        
        // Simuler le vote
        setTimeout(() => {
            button.innerHTML = '<i class="fas fa-check"></i> Vote enregistré!';
            button.style.background = 'linear-gradient(135deg, #28a745, #20c997)';
            showNotification('Vote enregistré avec succès!', 'success');
        }, 1500);
    }
});
