document.addEventListener('DOMContentLoaded', function() {
    // Animation des étoiles - repositionnement aléatoire
    function randomizeStar(star) {
        const size = Math.random() * 4 + 2;
        star.style.width = size + 'px';
        star.style.height = size + 'px';
        star.style.top = Math.random() * 100 + '%';
        star.style.left = Math.random() * 100 + '%';
        
        // Animation delay
        const delay = Math.random() * 5;
        star.style.animationDelay = delay + 's';
        
        // Animation duration
        const duration = Math.random() * 2 + 2;
        star.style.animationDuration = duration + 's';
    }
    
    // Initialiser toutes les étoiles avec des positions et tailles aléatoires
    const stars = document.querySelectorAll('.star');
    stars.forEach(randomizeStar);
    
    // Animation interactive sur le code d'erreur 404
    const errorCode = document.querySelector('.error-code');
    
    errorCode.addEventListener('mouseover', function() {
        this.style.transform = 'scale(1.1) rotate(3deg)';
        this.style.color = 'var(--accent-color)';
        this.style.transition = 'all 0.3s ease';
    });
    
    errorCode.addEventListener('mouseout', function() {
        this.style.transform = 'scale(1) rotate(0deg)';
        this.style.color = 'var(--white)';
    });
    
    // Animation du bouton "Retour à l'accueil"
    const homeButton = document.querySelector('.btn-home');
    
    homeButton.addEventListener('mouseover', function() {
        this.style.transform = 'translateY(-5px)';
        this.style.boxShadow = '0 10px 20px rgba(255, 173, 0, 0.4)';
    });
    
    homeButton.addEventListener('mouseout', function() {
        this.style.transform = 'translateY(0)';
        this.style.boxShadow = '0 5px 15px rgba(255, 173, 0, 0.3)';
    });
    
    // Effet parallaxe sur les étoiles lors du mouvement de la souris
    document.addEventListener('mousemove', function(e) {
        const xAxis = (window.innerWidth / 2 - e.pageX) / 50;
        const yAxis = (window.innerHeight / 2 - e.pageY) / 50;
        
        stars.forEach(star => {
            const depth = parseFloat(star.style.width) / 3;
            star.style.transform = `translate(${xAxis * depth}px, ${yAxis * depth}px)`;
        });
    });
});
