/**
 * Société de Déménagement Casablanca
 * Main JavaScript File
 */

document.addEventListener('DOMContentLoaded', function() {
    // Variables
    const navToggle = document.getElementById('navToggle');
    const navbar = document.querySelector('.navbar');
    const dropdowns = document.querySelectorAll('.dropdown');

    // Toggle mobile menu
    navToggle.addEventListener('click', function() {
        navbar.classList.toggle('active');

        // Animate hamburger icon
        this.classList.toggle('active');
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        const isClickInsideNav = navbar.contains(event.target);
        const isClickOnToggle = navToggle.contains(event.target);

        if (!isClickInsideNav && !isClickOnToggle && navbar.classList.contains('active')) {
            navbar.classList.remove('active');
            navToggle.classList.remove('active');
        }
    });

    // Handle dropdowns on mobile
    if (window.innerWidth < 768) {
        dropdowns.forEach(dropdown => {
            const dropdownToggle = dropdown.querySelector('.nav-link');

            dropdownToggle.addEventListener('click', function(e) {
                e.preventDefault();
                dropdown.classList.toggle('active');

                // Close other dropdowns
                dropdowns.forEach(otherDropdown => {
                    if (otherDropdown !== dropdown && otherDropdown.classList.contains('active')) {
                        otherDropdown.classList.remove('active');
                    }
                });
            });
        });
    }

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();

            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                window.scrollTo({
                    top: target.offsetTop - 80, // Adjust for header height
                    behavior: 'smooth'
                });
            }
        });
    });

    // Hero slider functionality
    const slides = document.querySelectorAll('.slide');
    let currentSlideIndex = 0;

    function showSlide(index) {
        slides.forEach(slide => slide.classList.remove('active'));

        if (index >= slides.length) {
            currentSlideIndex = 0;
        } else if (index < 0) {
            currentSlideIndex = slides.length - 1;
        } else {
            currentSlideIndex = index;
        }

        slides[currentSlideIndex].classList.add('active');
    }

    // Auto slide change (if there's more than one slide)
    if (slides.length > 1) {
        setInterval(() => {
            showSlide(currentSlideIndex + 1);
        }, 5000); // Change slide every 5 seconds
    }

    // Reveal animations on scroll
    const revealElements = document.querySelectorAll('.service-card, .about-content, .contact-card');

    function revealOnScroll() {
        revealElements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;

            if (elementTop < windowHeight - 100) {
                element.classList.add('revealed');
            }
        });
    }

    // Add reveal class in CSS
    const styleSheet = document.styleSheets[0];
    const revealRule = `
        .service-card, .about-content, .contact-card {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        
        .service-card.revealed, .about-content.revealed, .contact-card.revealed {
            opacity: 1;
            transform: translateY(0);
        }
    `;

    if (styleSheet.insertRule) {
        styleSheet.insertRule(revealRule, styleSheet.cssRules.length);
    } else if (styleSheet.addRule) {
        styleSheet.addRule(revealRule);
    }

    // Initial check and add scroll event
    revealOnScroll();
    window.addEventListener('scroll', revealOnScroll);

    // Add active class to current navigation item
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link');

    navLinks.forEach(link => {
        const linkPath = link.getAttribute('href');

        if (linkPath === currentPath ||
            (currentPath === '/http://demenagement-casablanca-maroc.com' && linkPath === '/') ||
            (currentPath === '/' && linkPath === '/http://demenagement-casablanca-maroc.com')) {
            link.parentElement.classList.add('active');
        }
    });
});