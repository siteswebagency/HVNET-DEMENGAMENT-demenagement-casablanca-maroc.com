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
    
    // Animation interactive sur l'icône de maintenance
    const maintenanceIcon = document.querySelector('.maintenance-icon');
    
    maintenanceIcon.addEventListener('mouseover', function() {
        this.style.transform = 'scale(1.2) rotate(180deg)';
        this.style.color = 'var(--white)';
        this.style.transition = 'all 0.5s ease';
    });
    
    maintenanceIcon.addEventListener('mouseout', function() {
        this.style.transform = 'scale(1) rotate(0deg)';
        this.style.color = 'var(--accent-color)';
        this.style.transition = 'all 0.5s ease';
    });
    
    // Animation du texte de la barre de progression
    const progressText = document.querySelector('.progress-text');
    const progressTexts = [
        'Maintenance en cours...',
        'Mise à jour des systèmes...',
        'Amélioration des fonctionnalités...',
        'Optimisation de la performance...',
        'Presque terminé...'
    ];
    
    let textIndex = 0;
    setInterval(function() {
        textIndex = (textIndex + 1) % progressTexts.length;
        progressText.style.opacity = 0;
        
        setTimeout(function() {
            progressText.textContent = progressTexts[textIndex];
            progressText.style.opacity = 1;
        }, 500);
    }, 4000);
    
    // Effet parallaxe sur les étoiles lors du mouvement de la souris
    document.addEventListener('mousemove', function(e) {
        const xAxis = (window.innerWidth / 2 - e.pageX) / 50;
        const yAxis = (window.innerHeight / 2 - e.pageY) / 50;
        
        stars.forEach(star => {
            const depth = parseFloat(star.style.width) / 3;
            star.style.transform = `translate(${xAxis * depth}px, ${yAxis * depth}px)`;
        });
    });
    
    // Animation de l'heure estimée de fin de maintenance
    const currentTime = new Date();
    let endTime = new Date(currentTime);
    endTime.setHours(endTime.getHours() + 3); // Ajoute 3 heures
    
    // Crée un élément pour afficher le temps restant si on veut l'ajouter plus tard
    const timeElement = document.createElement('div');
    timeElement.classList.add('maintenance-time');
    
    // Mise à jour de la barre de progression pour donner l'impression que le travail avance
    let progress = 20;
    const progressBar = document.querySelector('.progress');
    const incrementProgress = () => {
        if (progress < 95) {
            progress += Math.random() * 5;
            if (progress > 95) progress = 95;
            progressBar.style.width = progress + '%';
        }
    };
    
    // Met à jour la progression toutes les 8-15 secondes
    setInterval(incrementProgress, Math.random() * 7000 + 8000);
});
