/**
 * Animations pour la page À propos - Société de Déménagement Casablanca
 */

document.addEventListener('DOMContentLoaded', function() {
    // Activer les animations au chargement pour les éléments visibles
    animateOnScroll();
    
    // Activer l'animation des compteurs
    startCounters();
    
    // Activer les animations lors du défilement
    window.addEventListener('scroll', function() {
        animateOnScroll();
    });
});

/**
 * Anime les éléments lorsqu'ils deviennent visibles dans la fenêtre
 */
function animateOnScroll() {
    const elements = document.querySelectorAll('.fade-in, .fade-in-sequence, .slide-in-left, .slide-in-right, .timeline-item, .counter-item');
    
    elements.forEach(element => {
        if (isElementInViewport(element)) {
            element.classList.add('visible');
        }
    });
}

/**
 * Détermine si un élément est visible dans la fenêtre
 * @param {HTMLElement} el - L'élément à vérifier
 * @returns {boolean} - Vrai si l'élément est visible
 */
function isElementInViewport(el) {
    const rect = el.getBoundingClientRect();
    
    return (
        rect.top <= (window.innerHeight || document.documentElement.clientHeight) * 0.8 &&
        rect.bottom >= 0
    );
}

/**
 * Démarre l'animation des compteurs lorsqu'ils sont visibles
 */
function startCounters() {
    const counterSection = document.querySelector('.counter-section');
    const counters = document.querySelectorAll('.counter');
    
    if (!counterSection || !counters.length) return;
    
    window.addEventListener('scroll', function() {
        if (isElementInViewport(counterSection)) {
            counters.forEach(counter => {
                if (!counter.classList.contains('counted')) {
                    counter.classList.add('counted');
                    animateCounter(counter);
                }
            });
        }
    });
    
    // Vérifier si les compteurs sont visibles au chargement
    if (isElementInViewport(counterSection)) {
        counters.forEach(counter => {
            counter.classList.add('counted');
            animateCounter(counter);
        });
    }
}

/**
 * Anime un compteur de 0 jusqu'à sa valeur finale
 * @param {HTMLElement} counter - L'élément compteur à animer
 */
function animateCounter(counter) {
    const target = parseInt(counter.getAttribute('data-count'));
    const duration = 2000; // durée de l'animation en millisecondes
    const frameDuration = 1000 / 60; // durée d'une frame (60 FPS)
    const totalFrames = Math.round(duration / frameDuration);
    
    let frame = 0;
    const countTo = parseInt(target, 10);
    
    const animate = () => {
        frame++;
        const progress = frame / totalFrames;
        const currentCount = Math.round(countTo * progress);
        
        // Mise à jour de la valeur du compteur
        counter.textContent = currentCount;
        
        // Continuer l'animation si on n'a pas atteint la valeur finale
        if (frame < totalFrames) {
            requestAnimationFrame(animate);
        }
    };
    
    animate();
}

/**
 * Application des délais d'animation pour les éléments qui ont un attribut data-delay
 */
document.addEventListener('DOMContentLoaded', function() {
    const delayedElements = document.querySelectorAll('[data-delay]');
    
    delayedElements.forEach(element => {
        const delay = element.getAttribute('data-delay');
        element.style.transitionDelay = delay + 'ms';
    });
});
