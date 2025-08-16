/*
==================================================
dev3 solutions - Advanced Animations
==================================================
Author: dev3 solutions
Version: 1.0
License: MIT License
==================================================
*/

/**
 * Advanced Animations Manager
 * Controls and manages all custom animations on the website
 */
class AnimationsManager {
    constructor() {
        // Animation settings
        this.settings = {
            enabled: true,
            reducedMotion: false,
            threshold: 0.2,
            duration: 800,
            delay: 50,
            once: true
        };
        
        // Animation elements
        this.elements = {
            reveal: document.querySelectorAll('.reveal'),
            counter: document.querySelectorAll('.counter'),
            typewriter: document.querySelectorAll('.typewriter'),
            parallax: document.querySelectorAll('.parallax'),
            cursor: document.querySelectorAll('.cursor-follow'),
            floatingObject: document.querySelectorAll('.floating'),
            gradientText: document.querySelectorAll('.animated-gradient'),
            digitalFlow: document.querySelectorAll('.digital-flow'),
            wave: document.querySelectorAll('.wave-animation'),
            lottie: document.querySelectorAll('.lottie-animation')
        };
        
        // Observers
        this.observers = {
            reveal: null,
            counter: null,
            typewriter: null
        };
        
        // Animation states
        this.states = {
            scrollY: 0,
            mouseX: 0,
            mouseY: 0,
            cursorPosition: { x: 0, y: 0 },
            digitalFlowItems: []
        };
        
        // Initialize
        this.init();
    }
    
    /**
     * Initialize animations
     */
    init() {
        // Check for reduced motion preference
        this.checkReducedMotion();
        
        // Initialize animations if enabled
        if (this.settings.enabled && !this.settings.reducedMotion) {
            this.initRevealAnimations();
            this.initCounterAnimations();
            this.initTypewriterAnimations();
            this.initParallaxEffects();
            this.initCursorEffects();
            this.initFloatingAnimations();
            this.initGradientAnimations();
            this.initDigitalFlowEffects();
            this.initWaveAnimations();
            this.initLottieAnimations();
        } else {
            // Show all elements without animations
            this.showAllElements();
        }
        
        // Add event listeners
        this.addEventListeners();
    }
    
    /**
     * Check if user prefers reduced motion
     */
    checkReducedMotion() {
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        this.settings.reducedMotion = prefersReducedMotion;
        
        // Listen for changes
        window.matchMedia('(prefers-reduced-motion: reduce)').addEventListener('change', (e) => {
            this.settings.reducedMotion = e.matches;
            
            if (e.matches) {
                // Disable animations
                this.disableAnimations();
            } else {
                // Re-enable animations
                this.enableAnimations();
            }
        });
    }
    
    /**
     * Initialize reveal animations
     */
    initRevealAnimations() {
        const revealElements = this.elements.reveal;
        
        if (revealElements.length === 0) return;
        
        // Create Intersection Observer
        this.observers.reveal = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Get animation type from class
                    const element = entry.target;
                    let animationType = 'fade-up';
                    
                    if (element.classList.contains('reveal-fade-down')) {
                        animationType = 'fade-down';
                    } else if (element.classList.contains('reveal-fade-left')) {
                        animationType = 'fade-left';
                    } else if (element.classList.contains('reveal-fade-right')) {
                        animationType = 'fade-right';
                    } else if (element.classList.contains('reveal-zoom')) {
                        animationType = 'zoom';
                    }
                    
                    // Add animation class
                    element.classList.add(`animate__${animationType}`);
                    
                    // Get delay from data attribute or use incremental delay
                    const delay = element.dataset.delay || 0;
                    element.style.animationDelay = `${delay}ms`;
                    
                    // Add active class
                    element.classList.add('active');
                    
                    // Unobserve if once is true
                    if (this.settings.once) {
                        this.observers.reveal.unobserve(element);
                    }
                } else if (!this.settings.once) {
                    // Remove active class if once is false
                    entry.target.classList.remove('active');
                }
            });
        }, {
            threshold: this.settings.threshold
        });
        
        // Observe elements
        revealElements.forEach(element => {
            this.observers.reveal.observe(element);
        });
    }
    
    /**
     * Initialize counter animations
     */
    initCounterAnimations() {
        const counterElements = this.elements.counter;
        
        if (counterElements.length === 0) return;
        
        // Create Intersection Observer
        this.observers.counter = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    const target = parseInt(element.getAttribute('data-count'));
                    const duration = parseInt(element.getAttribute('data-duration')) || 2000;
                    
                    // Animate counter
                    this.animateCounter(element, 0, target, duration);
                    
                    // Unobserve after animation
                    this.observers.counter.unobserve(element);
                }
            });
        }, {
            threshold: 0.5
        });
        
        // Observe elements
        counterElements.forEach(element => {
            this.observers.counter.observe(element);
        });
    }
    
    /**
     * Animate counter from start to end
     * @param {HTMLElement} element - Counter element
     * @param {number} start - Start value
     * @param {number} end - End value
     * @param {number} duration - Animation duration in ms
     */
    animateCounter(element, start, end, duration) {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const value = Math.floor(progress * (end - start) + start);
            
            element.innerText = value;
            
            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                element.innerText = end;
            }
        };
        
        window.requestAnimationFrame(step);
    }
    
    /**
     * Initialize typewriter animations
     */
    initTypewriterAnimations() {
        const typewriterElements = this.elements.typewriter;
        
        if (typewriterElements.length === 0) return;
        
        // Create Intersection Observer
        this.observers.typewriter = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    const text = element.getAttribute('data-text') || element.innerText;
                    const speed = parseInt(element.getAttribute('data-speed')) || 100;
                    
                    // Clear element
                    element.innerText = '';
                    
                    // Start typewriter animation
                    let i = 0;
                    const typeWriter = () => {
                        if (i < text.length) {
                            element.innerHTML += text.charAt(i);
                            i++;
                            setTimeout(typeWriter, speed);
                        }
                    };
                    
                    typeWriter();
                    
                    // Unobserve after animation
                    this.observers.typewriter.unobserve(element);
                }
            });
        }, {
            threshold: 0.5
        });
        
        // Observe elements
        typewriterElements.forEach(element => {
            this.observers.typewriter.observe(element);
        });
    }
    
    /**
     * Initialize parallax effects
     */
    initParallaxEffects() {
        const parallaxElements = this.elements.parallax;
        
        if (parallaxElements.length === 0) return;
        
        // Store initial positions
        parallaxElements.forEach(element => {
            // Get speed from data attribute
            const speed = parseFloat(element.getAttribute('data-parallax-speed')) || 0.2;
            element.setAttribute('data-parallax-speed', speed);
        });
        
        // Handle scroll for parallax effect
        window.addEventListener('scroll', () => {
            this.states.scrollY = window.scrollY;
            
            // Apply parallax effect
            parallaxElements.forEach(element => {
                const speed = parseFloat(element.getAttribute('data-parallax-speed'));
                const yPos = -(this.states.scrollY * speed);
                
                element.style.transform = `translate3d(0, ${yPos}px, 0)`;
            });
        });
    }
    
    /**
     * Initialize cursor effects
     */
    initCursorEffects() {
        const cursorElements = this.elements.cursor;
        
        if (cursorElements.length === 0) return;
        
        // Create custom cursor element if it doesn't exist
        let customCursor = document.querySelector('.custom-cursor');
        
        if (!customCursor) {
            customCursor = document.createElement('div');
            customCursor.className = 'custom-cursor';
            document.body.appendChild(customCursor);
            
            // Create inner cursor
            const innerCursor = document.createElement('div');
            innerCursor.className = 'custom-cursor-inner';
            customCursor.appendChild(innerCursor);
        }
        
        // Track mouse position
        document.addEventListener('mousemove', (e) => {
            this.states.mouseX = e.clientX;
            this.states.mouseY = e.clientY;
            
            // Update cursor position with smooth transition
            this.states.cursorPosition.x += (this.states.mouseX - this.states.cursorPosition.x) * 0.1;
            this.states.cursorPosition.y += (this.states.mouseY - this.states.cursorPosition.y) * 0.1;
            
            // Update custom cursor position
            customCursor.style.transform = `translate3d(${this.states.mouseX}px, ${this.states.mouseY}px, 0)`;
        });
        
        // Handle cursor effect for elements
        cursorElements.forEach(element => {
            element.addEventListener('mouseenter', () => {
                customCursor.classList.add('active');
                
                // Get cursor effect type
                if (element.classList.contains('cursor-hover')) {
                    customCursor.classList.add('hover');
                } else if (element.classList.contains('cursor-view')) {
                    customCursor.classList.add('view');
                } else if (element.classList.contains('cursor-drag')) {
                    customCursor.classList.add('drag');
                }
            });
            
            element.addEventListener('mouseleave', () => {
                customCursor.classList.remove('active', 'hover', 'view', 'drag');
            });
        });
    }
    
    /**
     * Initialize floating animations
     */
    initFloatingAnimations() {
        const floatingElements = this.elements.floatingObject;
        
        if (floatingElements.length === 0) return;
        
        floatingElements.forEach(element => {
            // Get animation parameters
            const amplitude = parseFloat(element.getAttribute('data-float-amplitude')) || 20;
            const period = parseFloat(element.getAttribute('data-float-period')) || 5000;
            
            // Set initial state
            element.style.transition = 'transform 0.1s ease-out';
            element.setAttribute('data-float-offset', 0);
            
            // Animate floating
            let startTime = Date.now();
            
            const animateFloat = () => {
                const time = Date.now() - startTime;
                const offset = amplitude * Math.sin(2 * Math.PI * time / period);
                
                element.style.transform = `translateY(${offset}px)`;
                element.setAttribute('data-float-offset', offset);
                
                requestAnimationFrame(animateFloat);
            };
            
            animateFloat();
        });
    }
    
    /**
     * Initialize gradient animations
     */
    initGradientAnimations() {
        const gradientElements = this.elements.gradientText;
        
        if (gradientElements.length === 0) return;
        
        gradientElements.forEach(element => {
            // Add animation if not already present
            if (!element.style.backgroundSize) {
                element.style.backgroundSize = '200% 200%';
                element.style.animation = 'gradientShift 3s ease infinite';
            }
        });
    }
    
    /**
     * Initialize digital flow effects
     */
    initDigitalFlowEffects() {
        const digitalFlowElements = this.elements.digitalFlow;
        
        if (digitalFlowElements.length === 0) return;
        
        digitalFlowElements.forEach((element, index) => {
            // Add shine effect on hover
            element.addEventListener('mouseenter', this.addShineEffect);
            element.addEventListener('mouseleave', this.removeShineEffect);
            
            // Store element in states
            this.states.digitalFlowItems.push({
                element: element,
                animating: false
            });
            
            // Add flow effect
            this.addFlowEffect(element, index);
        });
    }
    
    /**
     * Add shine effect to element
     * @param {Event} e - Mouse event
     */
    addShineEffect(e) {
        const element = e.currentTarget;
        
        // Check if shine element already exists
        let shine = element.querySelector('.shine-effect');
        
        if (!shine) {
            shine = document.createElement('div');
            shine.className = 'shine-effect';
            element.appendChild(shine);
        }
        
        // Calculate shine position
        const rect = element.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        
        // Update shine position
        shine.style.top = `${y}px`;
        shine.style.left = `${x}px`;
        shine.style.opacity = '1';
    }
    
    /**
     * Remove shine effect from element
     * @param {Event} e - Mouse event
     */
    removeShineEffect(e) {
        const element = e.currentTarget;
        const shine = element.querySelector('.shine-effect');
        
        if (shine) {
            shine.style.opacity = '0';
        }
    }
    
    /**
     * Add flow effect to element
     * @param {HTMLElement} element - Element to add effect to
     * @param {number} index - Element index
     */
    addFlowEffect(element, index) {
        // Create flow line if it doesn't exist
        let flowLine = element.querySelector('.flow-line');
        
        if (!flowLine) {
            flowLine = document.createElement('div');
            flowLine.className = 'flow-line';
            element.appendChild(flowLine);
        }
        
        // Set initial state
        flowLine.style.cssText = `
            position: absolute;
            bottom: 0;
            left: 0;
            height: 2px;
            width: 0;
            background: linear-gradient(to right, transparent, var(--primary-color), transparent);
            opacity: 0.5;
            z-index: 1;
        `;
        
        // Animate flow line
        const animateFlow = () => {
            // Check if element is in viewport
            const rect = element.getBoundingClientRect();
            const isInViewport = (
                rect.top >= 0 &&
                rect.left >= 0 &&
                rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
                rect.right <= (window.innerWidth || document.documentElement.clientWidth)
            );
            
            if (isInViewport && !this.states.digitalFlowItems[index].animating) {
                // Set animating state
                this.states.digitalFlowItems[index].animating = true;
                
                // Animate width
                flowLine.style.width = '0';
                flowLine.style.transition = 'width 2s ease-in-out';
                
                setTimeout(() => {
                    flowLine.style.width = '100%';
                    
                    // Reset after animation
                    setTimeout(() => {
                        flowLine.style.width = '0';
                        this.states.digitalFlowItems[index].animating = false;
                    }, 2000);
                }, 100);
            }
            
            // Request next frame
            requestAnimationFrame(animateFlow);
        };
        
        animateFlow();
    }
    
    /**
     * Initialize wave animations
     */
    initWaveAnimations() {
        const waveElements = this.elements.wave;
        
        if (waveElements.length === 0) return;
        
        waveElements.forEach(element => {
            // Get wave parameters
            const amplitude = parseFloat(element.getAttribute('data-wave-amplitude')) || 20;
            const frequency = parseFloat(element.getAttribute('data-wave-frequency')) || 0.02;
            const speed = parseFloat(element.getAttribute('data-wave-speed')) || 0.1;
            
            // Create canvas element
            const canvas = document.createElement('canvas');
            canvas.className = 'wave-canvas';
            canvas.style.cssText = `
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: -1;
            `;
            
            // Add canvas to element
            element.appendChild(canvas);
            
            // Set canvas size
            canvas.width = element.offsetWidth;
            canvas.height = element.offsetHeight;
            
            // Get context
            const ctx = canvas.getContext('2d');
            
            // Animation variables
            let time = 0;
            
            // Draw wave
            const drawWave = () => {
                // Clear canvas
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                
                // Update time
                time += speed;
                
                // Draw wave
                ctx.beginPath();
                
                for (let x = 0; x <= canvas.width; x += 10) {
                    const y = amplitude * Math.sin(frequency * x + time) + canvas.height / 2;
                    
                    if (x === 0) {
                        ctx.moveTo(x, y);
                    } else {
                        ctx.lineTo(x, y);
                    }
                }
                
                ctx.lineTo(canvas.width, canvas.height);
                ctx.lineTo(0, canvas.height);
                ctx.closePath();
                
                // Create gradient
                const gradient = ctx.createLinearGradient(0, 0, canvas.width, 0);
                gradient.addColorStop(0, 'rgba(94, 53, 177, 0.2)');
                gradient.addColorStop(0.5, 'rgba(33, 150, 243, 0.2)');
                gradient.addColorStop(1, 'rgba(94, 53, 177, 0.2)');
                
                ctx.fillStyle = gradient;
                ctx.fill();
                
                // Request next frame
                requestAnimationFrame(drawWave);
            };
            
            drawWave();
            
            // Handle window resize
            window.addEventListener('resize', () => {
                canvas.width = element.offsetWidth;
                canvas.height = element.offsetHeight;
            });
        });
    }
    
    /**
     * Initialize Lottie animations
     */
    initLottieAnimations() {
        const lottieElements = this.elements.lottie;
        
        if (lottieElements.length === 0 || !window.lottie) return;
        
        lottieElements.forEach(element => {
            // Get animation path
            const path = element.getAttribute('data-lottie-path');
            
            if (path) {
                // Load animation
                const animation = window.lottie.loadAnimation({
                    container: element,
                    renderer: 'svg',
                    loop: true,
                    autoplay: false,
                    path: path
                });
                
                // Create Intersection Observer
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            animation.play();
                        } else {
                            animation.pause();
                        }
                    });
                }, {
                    threshold: 0.1
                });
                
                // Observe element
                observer.observe(element);
            }
        });
    }
    
    /**
     * Add event listeners
     */
    addEventListeners() {
        // Window resize
        window.addEventListener('resize', this.handleResize.bind(this));
        
        // Toggle animations
        document.addEventListener('toggleAnimations', (e) => {
            if (e.detail && e.detail.enabled !== undefined) {
                if (e.detail.enabled) {
                    this.enableAnimations();
                } else {
                    this.disableAnimations();
                }
            } else {
                this.toggleAnimations();
            }
        });
    }
    
    /**
     * Handle window resize
     */
    handleResize() {
        // Update canvas sizes for wave animations
        const waveElements = this.elements.wave;
        
        waveElements.forEach(element => {
            const canvas = element.querySelector('.wave-canvas');
            
            if (canvas) {
                canvas.width = element.offsetWidth;
                canvas.height = element.offsetHeight;
            }
        });
    }
    
    /**
     * Toggle animations on/off
     */
    toggleAnimations() {
        this.settings.enabled = !this.settings.enabled;
        
        if (this.settings.enabled) {
            this.enableAnimations();
        } else {
            this.disableAnimations();
        }
    }
    
    /**
     * Enable animations
     */
    enableAnimations() {
        this.settings.enabled = true;
        
        // Re-initialize animations
        this.init();
    }
    
    /**
     * Disable animations
     */
    disableAnimations() {
        this.settings.enabled = false;
        
        // Disconnect observers
        if (this.observers.reveal) this.observers.reveal.disconnect();
        if (this.observers.counter) this.observers.counter.disconnect();
        if (this.observers.typewriter) this.observers.typewriter.disconnect();
        
        // Show all elements
        this.showAllElements();
    }
    
    /**
     * Show all elements without animations
     */
    showAllElements() {
        // Show reveal elements
        this.elements.reveal.forEach(element => {
            element.style.opacity = '1';
            element.style.transform = 'none';
            element.classList.add('active');
        });
        
        // Show counter elements with final values
        this.elements.counter.forEach(element => {
            const target = parseInt(element.getAttribute('data-count'));
            element.innerText = target;
        });
        
        // Show typewriter elements with full text
        this.elements.typewriter.forEach(element => {
            const text = element.getAttribute('data-text') || element.getAttribute('data-original-text') || element.innerText;
            element.innerText = text;
        });
    }
}

// Initialize animations when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.animationsManager = new AnimationsManager();
});

/**
 * Scroll to element with smooth animation
 * @param {string} elementId - Element ID to scroll to
 * @param {number} offset - Offset from the top
 * @param {number} duration - Animation duration in ms
 */
function scrollToElement(elementId, offset = 0, duration = 1000) {
    const element = document.getElementById(elementId);
    
    if (!element) return;
    
    const startPosition = window.pageYOffset;
    const targetPosition = element.getBoundingClientRect().top + window.pageYOffset - offset;
    const distance = targetPosition - startPosition;
    let startTime = null;
    
    function animation(currentTime) {
        if (startTime === null) startTime = currentTime;
        const timeElapsed = currentTime - startTime;
        const progress = Math.min(timeElapsed / duration, 1);
        const easeInOutQuad = progress => progress < 0.5
            ? 2 * progress * progress
            : 1 - Math.pow(-2 * progress + 2, 2) / 2;
        
        window.scrollTo(0, startPosition + distance * easeInOutQuad(progress));
        
        if (timeElapsed < duration) {
            requestAnimationFrame(animation);
        }
    }
    
    requestAnimationFrame(animation);
}

/**
 * Toggle animation on element
 * @param {string} elementId - Element ID
 * @param {string} animation - Animation name
 * @param {boolean} remove - Remove animation after completion
 */
function toggleElementAnimation(elementId, animation, remove = true) {
    const element = document.getElementById(elementId);
    
    if (!element) return;
    
    // Add animation class
    element.classList.add(`animate__${animation}`);
    
    // Remove animation class after completion
    if (remove) {
        element.addEventListener('animationend', () => {
            element.classList.remove(`animate__${animation}`);
        }, { once: true });
    }
}

/**
 * Custom reveal animation for specific element
 * @param {string} elementId - Element ID
 * @param {string} animation - Animation type (fade-up, fade-down, fade-left, fade-right, zoom)
 * @param {number} delay - Animation delay in ms
 */
function revealElement(elementId, animation = 'fade-up', delay = 0) {
    const element = document.getElementById(elementId);
    
    if (!element) return;
    
    // Create observer for single element
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Add animation class after delay
                setTimeout(() => {
                    element.classList.add(`animate__${animation}`);
                    element.classList.add('active');
                }, delay);
                
                // Unobserve after animation
                observer.unobserve(element);
            }
        });
    }, {
        threshold: 0.2
    });
    
    // Observe element
    observer.observe(element);
}