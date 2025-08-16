/*
==================================================
dev3 solutions - Theme Switcher
==================================================
Author: dev3 solutions
Version: 1.0
License: MIT License
==================================================
*/

/**
 * Advanced Theme Switcher with System Preference Detection
 * - Handles light/dark mode switching
 * - Persists user preferences using localStorage
 * - Detects system color scheme preferences
 * - Provides smooth transitions between themes
 * - Supports keyboard accessibility
 */

class ThemeSwitcher {
    constructor(options = {}) {
        // Default options
        this.options = {
            toggleSelector: '#themeToggle',
            htmlElement: document.documentElement,
            storageKey: 'theme',
            defaultTheme: 'light',
            darkTheme: 'dark',
            lightTheme: 'light',
            transitionDuration: 500,
            detectSystemPreference: true,
            enableKeyboardShortcut: true,
            keyboardShortcut: 'Alt+T',
            ...options
        };

        // Get toggle element
        this.toggleElement = document.querySelector(this.options.toggleSelector);
        
        // Initialize
        this.init();
    }

    /**
     * Initialize theme switcher
     */
    init() {
        // Set initial theme
        this.setInitialTheme();
        
        // Add event listeners
        this.addEventListeners();
        
        // Set initial ARIA attributes
        this.updateAriaAttributes();
    }

    /**
     * Set initial theme based on storage or system preference
     */
    setInitialTheme() {
        // Check for saved theme preference
        const savedTheme = localStorage.getItem(this.options.storageKey);
        
        if (savedTheme) {
            // Use saved theme
            this.setTheme(savedTheme);
        } else if (this.options.detectSystemPreference) {
            // Check system preference
            const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const theme = systemPrefersDark ? this.options.darkTheme : this.options.lightTheme;
            this.setTheme(theme);
        } else {
            // Use default theme
            this.setTheme(this.options.defaultTheme);
        }
    }

    /**
     * Add event listeners for theme toggle and system preference changes
     */
    addEventListeners() {
        if (this.toggleElement) {
            // Click event
            this.toggleElement.addEventListener('click', () => this.toggleTheme());
            
            // Keyboard events for accessibility
            this.toggleElement.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    this.toggleTheme();
                }
            });
        }
        
        // Listen for system theme changes
        if (this.options.detectSystemPreference) {
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                if (!localStorage.getItem(this.options.storageKey)) {
                    // Only auto-switch if user hasn't manually set a preference
                    const newTheme = e.matches ? this.options.darkTheme : this.options.lightTheme;
                    this.setTheme(newTheme);
                }
            });
        }
        
        // Add keyboard shortcut
        if (this.options.enableKeyboardShortcut) {
            this.setupKeyboardShortcut();
        }
    }

    /**
     * Toggle between light and dark themes
     */
    toggleTheme() {
        const currentTheme = this.options.htmlElement.getAttribute('data-theme');
        const newTheme = currentTheme === this.options.darkTheme ? this.options.lightTheme : this.options.darkTheme;
        
        this.setTheme(newTheme);
        
        // Store theme preference
        localStorage.setItem(this.options.storageKey, newTheme);
        
        // Add haptic feedback for mobile devices
        if (navigator.vibrate) {
            navigator.vibrate(50);
        }
        
        // Update ARIA attributes
        this.updateAriaAttributes();
        
        // Dispatch custom event
        const event = new CustomEvent('themeChanged', { detail: { theme: newTheme } });
        document.dispatchEvent(event);
    }

    /**
     * Set theme directly
     * @param {string} theme - Theme name
     */
    setTheme(theme) {
        // Set theme attribute
        this.options.htmlElement.setAttribute('data-theme', theme);
        
        // Update ARIA attributes
        this.updateAriaAttributes();
    }

    /**
     * Update ARIA attributes for accessibility
     */
    updateAriaAttributes() {
        if (this.toggleElement) {
            const currentTheme = this.options.htmlElement.getAttribute('data-theme');
            const isDark = currentTheme === this.options.darkTheme;
            
            // Update ARIA label
            this.toggleElement.setAttribute('aria-label', isDark ? 'Switch to light theme' : 'Switch to dark theme');
            
            // Update ARIA pressed
            this.toggleElement.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        }
    }

    /**
     * Setup keyboard shortcut for theme toggle
     */
    setupKeyboardShortcut() {
        document.addEventListener('keydown', (e) => {
            // Parse keyboard shortcut
            const shortcut = this.options.keyboardShortcut.split('+');
            const hasModifier = shortcut.length > 1;
            
            const key = shortcut[hasModifier ? 1 : 0].toLowerCase();
            const modifier = hasModifier ? shortcut[0].toLowerCase() : null;
            
            // Check if shortcut keys are pressed
            const keyMatches = e.key.toLowerCase() === key;
            const modifierMatches = !hasModifier || 
                (modifier === 'ctrl' && e.ctrlKey) ||
                (modifier === 'alt' && e.altKey) ||
                (modifier === 'shift' && e.shiftKey);
            
            if (keyMatches && modifierMatches) {
                e.preventDefault();
                this.toggleTheme();
            }
        });
    }

    /**
     * Get current theme
     * @returns {string} Current theme
     */
    getCurrentTheme() {
        return this.options.htmlElement.getAttribute('data-theme');
    }

    /**
     * Check if current theme is dark
     * @returns {boolean} True if dark theme is active
     */
    isDarkTheme() {
        return this.getCurrentTheme() === this.options.darkTheme;
    }
}

/**
 * Enhanced Theme Effects
 * Adds visual effects when switching themes
 */
class ThemeEffects {
    constructor(themeSwitcher) {
        this.themeSwitcher = themeSwitcher;
        this.init();
    }

    /**
     * Initialize theme effects
     */
    init() {
        // Listen for theme changes
        document.addEventListener('themeChanged', (e) => {
            this.handleThemeChange(e.detail.theme);
        });
    }

    /**
     * Handle theme change
     * @param {string} theme - New theme
     */
    handleThemeChange(theme) {
        // Add transition overlay effect
        this.createTransitionOverlay(theme);
        
        // Update theme-specific elements
        this.updateThemeElements(theme);
    }

    /**
     * Create transition overlay for smooth theme change
     * @param {string} theme - New theme
     */
    createTransitionOverlay(theme) {
        // Create overlay element
        const overlay = document.createElement('div');
        overlay.className = 'theme-transition-overlay';
        overlay.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: ${theme === 'dark' ? '#121212' : '#ffffff'};
            z-index: 9999;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        `;
        
        // Add to body
        document.body.appendChild(overlay);
        
        // Trigger fade in
        setTimeout(() => {
            overlay.style.opacity = '0.3';
            
            // Fade out after transition
            setTimeout(() => {
                overlay.style.opacity = '0';
                
                // Remove after fade out
                setTimeout(() => {
                    document.body.removeChild(overlay);
                }, 300);
            }, 300);
        }, 10);
    }

    /**
     * Update theme-specific elements
     * @param {string} theme - New theme
     */
    updateThemeElements(theme) {
        const isDark = theme === 'dark';
        
        // Update meta theme-color
        const metaThemeColor = document.querySelector('meta[name="theme-color"]');
        if (metaThemeColor) {
            metaThemeColor.setAttribute('content', isDark ? '#121212' : '#ffffff');
        }
        
        // Update logo if there are different versions
        const logoElements = document.querySelectorAll('.logo-switchable');
        logoElements.forEach(logo => {
            if (logo.dataset.darkLogo && logo.dataset.lightLogo) {
                logo.src = isDark ? logo.dataset.darkLogo : logo.dataset.lightLogo;
            }
        });
        
        // Update any theme-specific icons
        const themeIcons = document.querySelectorAll('.theme-icon-switchable');
        themeIcons.forEach(icon => {
            if (icon.dataset.darkIcon && icon.dataset.lightIcon) {
                icon.className = isDark ? icon.dataset.darkIcon : icon.dataset.lightIcon;
            }
        });
    }
}

/**
 * Initialize Theme Switcher
 */
document.addEventListener('DOMContentLoaded', function() {
    // Create theme switcher instance
    const themeSwitcher = new ThemeSwitcher({
        toggleSelector: '#themeToggle',
        detectSystemPreference: true,
        enableKeyboardShortcut: true,
        keyboardShortcut: 'Alt+T'
    });
    
    // Initialize theme effects
    const themeEffects = new ThemeEffects(themeSwitcher);
    
    // Expose to global scope if needed
    window.themeSwitcher = themeSwitcher;
});

/**
 * Helper function to toggle theme
 * Can be called from other scripts
 */
function toggleTheme() {
    if (window.themeSwitcher) {
        window.themeSwitcher.toggleTheme();
    } else {
        console.warn('Theme switcher not initialized');
    }
}

/**
 * Get current theme
 * @returns {string} Current theme
 */
function getCurrentTheme() {
    if (window.themeSwitcher) {
        return window.themeSwitcher.getCurrentTheme();
    } else {
        return document.documentElement.getAttribute('data-theme') || 'light';
    }
}

/**
 * Check if dark theme is active
 * @returns {boolean} True if dark theme is active
 */
function isDarkTheme() {
    if (window.themeSwitcher) {
        return window.themeSwitcher.isDarkTheme();
    } else {
        return document.documentElement.getAttribute('data-theme') === 'dark';
    }
}