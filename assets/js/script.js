/*
==================================================
dev3 solutions - Main JavaScript
==================================================
Author: dev3 solutions
Version: 1.0
License: MIT License
==================================================
*/

(function() {
    'use strict';

    // Preloader
    const preloader = document.getElementById('preloader');
    if (preloader) {
        window.addEventListener('load', () => {
            preloader.classList.add('fade-out');
            setTimeout(() => {
                preloader.style.display = 'none';
            }, 500);
        });
    }

    // Initialize AOS (Animate On Scroll)
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: true,
        mirror: false
    });

    // Navbar Scroll Effect
    const navbar = document.querySelector('.navbar');
    function checkScroll() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }

    window.addEventListener('scroll', checkScroll);
    window.addEventListener('load', checkScroll);

    // Back to Top Button
    const backToTopBtn = document.querySelector('.back-to-top');
    if (backToTopBtn) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTopBtn.classList.add('show');
            } else {
                backToTopBtn.classList.remove('show');
            }
        });

        backToTopBtn.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // Counter Animation
    function startCounter() {
        const counters = document.querySelectorAll('.counter');
        
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-count'));
            const count = parseInt(counter.innerText);
            const increment = target / 100;
            
            if (count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(startCounter, 20);
            } else {
                counter.innerText = target;
            }
        });
    }

    // Start counter when elements are in viewport
    const counterSection = document.querySelector('.stats-section');
    if (counterSection) {
        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                startCounter();
                observer.unobserve(counterSection);
            }
        }, { threshold: 0.5 });
        
        observer.observe(counterSection);
    }

    // Testimonial Slider
    const testimonialSlider = document.querySelector('.testimonial-slider');
    if (testimonialSlider) {
        const testimonialItems = testimonialSlider.querySelectorAll('.testimonial-item');
        const navDots = document.querySelectorAll('.nav-dot');
        const prevBtn = document.querySelector('.nav-prev');
        const nextBtn = document.querySelector('.nav-next');
        let currentIndex = 0;

        // Initialize first slide
        testimonialItems[0].classList.add('active');
        navDots[0].classList.add('active');

        // Function to show slide
        function showSlide(index) {
            // Remove active class from all slides and dots
            testimonialItems.forEach(item => item.classList.remove('active'));
            navDots.forEach(dot => dot.classList.remove('active'));
            
            // Add active class to current slide and dot
            testimonialItems[index].classList.add('active');
            navDots[index].classList.add('active');
            
            // Update current index
            currentIndex = index;
        }

        // Next slide
        function nextSlide() {
            let nextIndex = currentIndex + 1;
            if (nextIndex >= testimonialItems.length) {
                nextIndex = 0;
            }
            showSlide(nextIndex);
        }

        // Previous slide
        function prevSlide() {
            let prevIndex = currentIndex - 1;
            if (prevIndex < 0) {
                prevIndex = testimonialItems.length - 1;
            }
            showSlide(prevIndex);
        }

        // Event listeners
        if (nextBtn) nextBtn.addEventListener('click', nextSlide);
        if (prevBtn) prevBtn.addEventListener('click', prevSlide);

        // Dot navigation
        navDots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                showSlide(index);
            });
        });

        // Auto slide (optional)
        let interval = setInterval(nextSlide, 5000);

        // Pause auto slide on hover
        testimonialSlider.addEventListener('mouseenter', () => {
            clearInterval(interval);
        });

        testimonialSlider.addEventListener('mouseleave', () => {
            interval = setInterval(nextSlide, 5000);
        });
    }

    // Project Filters
    const filterBtns = document.querySelectorAll('.filter-btn');
    const projectItems = document.querySelectorAll('.project-item');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            filterBtns.forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            const filterValue = this.getAttribute('data-filter');
            
            projectItems.forEach(item => {
                if (filterValue === 'all') {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.classList.add('fadeIn');
                    }, 50);
                } else if (item.classList.contains(filterValue)) {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.classList.add('fadeIn');
                    }, 50);
                } else {
                    item.style.display = 'none';
                    item.classList.remove('fadeIn');
                }
            });
            
            // Remove fadeIn animation after completion
            setTimeout(() => {
                projectItems.forEach(item => {
                    if (item.style.display === 'block') {
                        item.classList.remove('fadeIn');
                    }
                });
            }, 500);
        });
    });

    // Form Validation
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Simple validation
            let isValid = true;
            const name = document.getElementById('name');
            const email = document.getElementById('email');
            const message = document.getElementById('message');
            
            // Reset previous error messages
            contactForm.querySelectorAll('.is-invalid').forEach(el => {
                el.classList.remove('is-invalid');
            });
            
            // Validate name
            if (name && name.value.trim() === '') {
                markInvalid(name);
                isValid = false;
            }
            
            // Validate email
            if (email && email.value.trim() === '') {
                markInvalid(email);
                isValid = false;
            } else if (email && !isValidEmail(email.value)) {
                markInvalid(email);
                isValid = false;
            }
            
            // Validate message
            if (message && message.value.trim() === '') {
                markInvalid(message);
                isValid = false;
            }
            
            // If form is valid, submit it
            if (isValid) {
                // Here you would typically send the form data to your server
                // For demonstration, we'll just show a success message
                const formMessage = document.querySelector('.form-message');
                if (formMessage) {
                    formMessage.innerHTML = '<div class="alert alert-success">Your message has been sent successfully. We will get back to you soon!</div>';
                }
                contactForm.reset();
                
                // In a real scenario, you would use AJAX to submit the form
                /*
                const formData = new FormData(contactForm);
                
                fetch('contact-process.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        formMessage.innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
                        contactForm.reset();
                    } else {
                        formMessage.innerHTML = '<div class="alert alert-danger">' + data.message + '</div>';
                    }
                })
                .catch(error => {
                    formMessage.innerHTML = '<div class="alert alert-danger">There was an error sending your message. Please try again later.</div>';
                });
                */
            }
        });
        
        // Form input focus event
        contactForm.querySelectorAll('.form-control, .form-select, .form-check-input').forEach(input => {
            input.addEventListener('focus', function() {
                this.classList.remove('is-invalid');
            });
        });
    }
    
    // Helper functions for form validation
    function markInvalid(input) {
        input.classList.add('is-invalid');
    }
    
    function isValidEmail(email) {
        const re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
        return re.test(String(email).toLowerCase());
    }

    // Scroll Reveal Animation
    const revealElements = document.querySelectorAll('.reveal');
    
    function checkReveal() {
        for (let i = 0; i < revealElements.length; i++) {
            const windowHeight = window.innerHeight;
            const elementTop = revealElements[i].getBoundingClientRect().top;
            const elementVisible = 150;
            
            if (elementTop < windowHeight - elementVisible) {
                revealElements[i].classList.add('active');
            }
        }
    }
    
    window.addEventListener('scroll', checkReveal);
    window.addEventListener('load', checkReveal);

    // Modal Video
    const videoButtons = document.querySelectorAll('.video-play-btn');
    if (videoButtons.length > 0) {
        videoButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetModal = document.querySelector(this.getAttribute('data-bs-target'));
                const iframe = targetModal.querySelector('iframe');
                const videoUrl = iframe.getAttribute('src');
                
                // Add autoplay parameter when opening modal
                if (videoUrl.indexOf('autoplay') === -1) {
                    iframe.setAttribute('src', videoUrl + (videoUrl.includes('?') ? '&' : '?') + 'autoplay=1');
                }
                
                // Reset video when closing modal
                targetModal.addEventListener('hidden.bs.modal', function() {
                    iframe.setAttribute('src', videoUrl);
                });
            });
        });
    }

    // Digital Flow Effects
    function setupDigitalFlowEffects() {
        // Contact form digital input effects
        const digitalInputs = document.querySelectorAll('.digital-input');
        digitalInputs.forEach(input => {
            const formControl = input.querySelector('.form-control');
            if (formControl) {
                formControl.addEventListener('focus', () => {
                    input.classList.add('focused');
                });
                
                formControl.addEventListener('blur', () => {
                    if (formControl.value === '') {
                        input.classList.remove('focused');
                    }
                });
            }
        });

        // Add active class to focused input
        const formControls = document.querySelectorAll('.form-control');
        formControls.forEach(control => {
            control.addEventListener('focus', function() {
                this.parentElement.classList.add('input-focused');
            });
            
            control.addEventListener('blur', function() {
                this.parentElement.classList.remove('input-focused');
            });
        });
    }

    setupDigitalFlowEffects();

    // Typing Effect Animation
    function setupTypingEffect() {
        const typingElements = document.querySelectorAll('.typing-effect');
        
        if (typingElements.length > 0 && window.innerWidth > 768) {
            typingElements.forEach(element => {
                const text = element.textContent;
                element.textContent = '';
                element.style.visibility = 'visible';
                
                let charIndex = 0;
                const typeInterval = setInterval(() => {
                    if (charIndex < text.length) {
                        element.textContent += text.charAt(charIndex);
                        charIndex++;
                    } else {
                        clearInterval(typeInterval);
                    }
                }, 100);
            });
        } else {
            // On mobile, just show the text without animation
            typingElements.forEach(element => {
                element.style.visibility = 'visible';
                element.style.animation = 'none';
                element.style.borderRight = 'none';
            });
        }
    }

    // Run typing effect when elements are in viewport
    const typingSection = document.querySelector('.contact-section');
    if (typingSection) {
        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                setupTypingEffect();
                observer.unobserve(typingSection);
            }
        }, { threshold: 0.3 });
        
        observer.observe(typingSection);
    }

    // Button Animation Effects
    const animatedButtons = document.querySelectorAll('.btn-animated');
    
    animatedButtons.forEach(button => {
        button.addEventListener('mouseenter', function(e) {
            const btnCircle = this.querySelector('.btn-circle');
            
            if (btnCircle) {
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                btnCircle.style.left = `${x}px`;
                btnCircle.style.top = `${y}px`;
            }
        });
    });

    // Theme Switcher
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            const htmlElement = document.documentElement;
            const currentTheme = htmlElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            htmlElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            
            // Optional: Add haptic feedback for mobile devices
            if (navigator.vibrate) {
                navigator.vibrate(50);
            }
        });
    }
})();