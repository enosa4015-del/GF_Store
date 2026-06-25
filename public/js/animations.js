// Sweet Store - Animations JavaScript

// Intersection Observer for scroll animations
const animateOnScroll = function() {
    const elements = document.querySelectorAll('.animate-on-scroll');
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
    
    elements.forEach(function(el) {
        observer.observe(el);
    });
};

// Parallax effect on hero section
const parallaxEffect = function() {
    const hero = document.querySelector('.hero-section');
    if (hero) {
        window.addEventListener('scroll', function() {
            var scrollPos = window.pageYOffset;
            hero.style.backgroundPositionY = scrollPos * 0.5 + 'px';
        });
    }
};

// Counter animation for stat numbers
const animateCounters = function() {
    const counters = document.querySelectorAll('.counter');
    counters.forEach(function(counter) {
        var target = parseInt(counter.getAttribute('data-target'));
        var duration = 2000;
        var step = Math.ceil(target / (duration / 16));
        var current = 0;
        
        var updateCounter = function() {
            current += step;
            if (current < target) {
                counter.textContent = current;
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target;
            }
        };
        
        var observer = new IntersectionObserver(function(entries) {
            if (entries[0].isIntersecting) {
                updateCounter();
                observer.unobserve(counter);
            }
        }, { threshold: 0.5 });
        
        observer.observe(counter);
    });
};

// Typing effect for hero text
const typingEffect = function() {
    const textElement = document.querySelector('.typing-text');
    if (textElement) {
        var text = textElement.textContent;
        textElement.textContent = '';
        var i = 0;
        var typeInterval = setInterval(function() {
            if (i < text.length) {
                textElement.textContent += text.charAt(i);
                i++;
            } else {
                clearInterval(typeInterval);
            }
        }, 50);
    }
};

// Card hover 3D tilt effect
const tiltEffect = function() {
    document.querySelectorAll('.product-card').forEach(function(card) {
        card.addEventListener('mousemove', function(e) {
            var rect = this.getBoundingClientRect();
            var x = e.clientX - rect.left;
            var y = e.clientY - rect.top;
            var centerX = rect.width / 2;
            var centerY = rect.height / 2;
            var rotateX = (y - centerY) / 20;
            var rotateY = (centerX - x) / 20;
            this.style.transform = 'perspective(1000px) rotateX(' + rotateX + 'deg) rotateY(' + rotateY + 'deg) scale3d(1.02, 1.02, 1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)';
        });
    });
};

// Page transition animation
const pageTransition = function() {
    document.querySelectorAll('a:not([target="_blank"]):not([href^="#"]):not([href^="javascript"]):not([href^="mailto"]):not([href^="tel"])').forEach(function(link) {
        if (link.hostname === window.location.hostname) {
            link.addEventListener('click', function(e) {
                // Only if we want page transitions
                // e.preventDefault(); const href = this.href; document.body.style.opacity = '0'; setTimeout(() => { window.location = href; }, 300);
            });
        }
    });
};

// Floating shapes animation
const createFloatingShapes = function() {
    const hero = document.querySelector('.hero-section');
    if (hero) {
        for (var i = 0; i < 6; i++) {
            var shape = document.createElement('div');
            shape.className = 'floating-shape';
            shape.style.cssText = 'position:absolute;border-radius:50%;background:rgba(255,255,255,0.1);' +
                'width:' + (30 + Math.random() * 60) + 'px;' +
                'height:' + (30 + Math.random() * 60) + 'px;' +
                'top:' + (Math.random() * 100) + '%;' +
                'left:' + (Math.random() * 100) + '%;' +
                'animation:floatShape ' + (3 + Math.random() * 4) + 's ease-in-out infinite;' +
                'animation-delay:' + (Math.random() * 2) + 's;';
            hero.appendChild(shape);
        }
    }
};

// Initialize all animations
document.addEventListener('DOMContentLoaded', function() {
    animateOnScroll();
    parallaxEffect();
    animateCounters();
    typingEffect();
    tiltEffect();
    pageTransition();
    createFloatingShapes();
});

// Add floating shape keyframe animation
var style = document.createElement('style');
style.textContent = '@keyframes floatShape { 0%,100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-20px) rotate(180deg); } }';
document.head.appendChild(style);