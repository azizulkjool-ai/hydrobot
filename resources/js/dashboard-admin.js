/**
 * ================================================
 * HYDROBOT DASHBOARD - PREMIUM INTERACTIONS
 * Enhanced JavaScript for smooth animations & UX
 * Version: 2.0
 * ================================================
 */

(function() {
    'use strict';

    // ===== CONFIGURATION =====
    const CONFIG = {
        loaderDuration: 1500,
        counterDuration: 2000,
        rippleDuration: 600,
        observerThreshold: 0.5
    };

    // ===== PAGE LOADER =====
    class PageLoader {
        constructor() {
            this.loader = document.getElementById('page-loader');
            this.init();
        }

        init() {
            window.addEventListener('load', () => {
                this.hide();
            });
        }

        hide() {
            setTimeout(() => {
                if (this.loader) {
                    this.loader.classList.add('hidden');
                    
                    // Remove from DOM after animation
                    setTimeout(() => {
                        this.loader.remove();
                    }, 500);
                }
            }, CONFIG.loaderDuration);
        }
    }

    // ===== NUMBER COUNTER ANIMATION =====
    class CounterAnimation {
        constructor() {
            this.counters = document.querySelectorAll('[data-counter="true"]');
            this.observers = new Map();
            this.init();
        }

        init() {
            this.counters.forEach(counter => {
                this.observeCounter(counter);
            });
        }

        observeCounter(element) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && !element.dataset.counted) {
                        this.animateCounter(element);
                        element.dataset.counted = 'true';
                    }
                });
            }, {
                threshold: CONFIG.observerThreshold
            });

            observer.observe(element);
            this.observers.set(element, observer);
        }

        animateCounter(element) {
            const target = parseInt(element.getAttribute('data-target')) || 0;
            const duration = CONFIG.counterDuration;
            const fps = 60;
            const totalFrames = (duration / 1000) * fps;
            const increment = target / totalFrames;
            
            let current = 0;
            let frame = 0;

            const animate = () => {
                frame++;
                current += increment;

                if (current >= target || frame >= totalFrames) {
                    element.textContent = this.formatNumber(target);
                    return;
                }

                element.textContent = this.formatNumber(Math.floor(current));
                requestAnimationFrame(animate);
            };

            requestAnimationFrame(animate);
        }

        formatNumber(num) {
            return num.toLocaleString('id-ID');
        }

        destroy() {
            this.observers.forEach(observer => observer.disconnect());
            this.observers.clear();
        }
    }

    // ===== RIPPLE EFFECT =====
    class RippleEffect {
        constructor() {
            this.buttons = document.querySelectorAll('.premium-button');
            this.init();
        }

        init() {
            this.buttons.forEach(button => {
                button.addEventListener('click', (e) => this.createRipple(e, button));
            });
        }

        createRipple(event, button) {
            const ripple = document.createElement('span');
            const rect = button.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = event.clientX - rect.left - size / 2;
            const y = event.clientY - rect.top - size / 2;

            ripple.style.cssText = `
                position: absolute;
                width: ${size}px;
                height: ${size}px;
                left: ${x}px;
                top: ${y}px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.5);
                transform: scale(0);
                animation: ripple-animation ${CONFIG.rippleDuration}ms ease-out;
                pointer-events: none;
            `;

            ripple.classList.add('ripple');
            button.appendChild(ripple);

            setTimeout(() => ripple.remove(), CONFIG.rippleDuration);
        }
    }

    // ===== CARD ENTRANCE ANIMATION =====
    class CardAnimation {
        constructor() {
            this.cards = document.querySelectorAll('.premium-card, .stat-card');
            this.init();
        }

        init() {
            this.cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100 * index);
            });
        }
    }

    // ===== TABLE ROW ANIMATION =====
    class TableAnimation {
        constructor() {
            this.rows = document.querySelectorAll('.premium-table tbody tr');
            this.init();
        }

        init() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateX(0)';
                        }, index * 50);
                    }
                });
            }, {
                threshold: 0.1
            });

            this.rows.forEach(row => {
                row.style.opacity = '0';
                row.style.transform = 'translateX(-20px)';
                row.style.transition = 'all 0.5s ease';
                observer.observe(row);
            });
        }
    }

    // ===== SMOOTH SCROLL =====
    class SmoothScroll {
        constructor() {
            this.init();
        }

        init() {
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', (e) => {
                    const href = anchor.getAttribute('href');
                    if (href === '#') return;

                    e.preventDefault();
                    const target = document.querySelector(href);
                    
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        }
    }

    // ===== FORM VALIDATION ENHANCEMENT =====
    class FormEnhancement {
        constructor() {
            this.forms = document.querySelectorAll('form');
            this.init();
        }

        init() {
            this.forms.forEach(form => {
                const submitBtn = form.querySelector('button[type="submit"]');
                
                if (submitBtn) {
                    form.addEventListener('submit', (e) => {
                        this.handleSubmit(submitBtn);
                    });
                }
            });
        }

        handleSubmit(button) {
            const originalText = button.innerHTML;
            button.disabled = true;
            button.style.opacity = '0.6';
            button.innerHTML = `
                <span style="display: flex; align-items: center; gap: 8px; position: relative; z-index: 1;">
                    <svg class="animate-spin" style="width: 16px; height: 16px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle style="opacity: 0.25;" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path style="opacity: 0.75;" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Processing...
                </span>
            `;

            // Reset after timeout (for demo purposes)
            setTimeout(() => {
                button.disabled = false;
                button.style.opacity = '1';
                button.innerHTML = originalText;
            }, 3000);
        }
    }

    // ===== TOOLTIP =====
    class Tooltip {
        constructor() {
            this.elements = document.querySelectorAll('[data-tooltip]');
            this.init();
        }

        init() {
            this.elements.forEach(element => {
                element.addEventListener('mouseenter', (e) => this.show(e));
                element.addEventListener('mouseleave', (e) => this.hide(e));
            });
        }

        show(event) {
            const text = event.target.getAttribute('data-tooltip');
            if (!text) return;

            const tooltip = document.createElement('div');
            tooltip.className = 'custom-tooltip';
            tooltip.textContent = text;
            tooltip.style.cssText = `
                position: absolute;
                background: rgba(15, 23, 42, 0.95);
                color: white;
                padding: 8px 12px;
                border-radius: 8px;
                font-size: 12px;
                font-weight: 500;
                white-space: nowrap;
                z-index: 10000;
                pointer-events: none;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
                border: 1px solid rgba(148, 163, 184, 0.2);
            `;

            document.body.appendChild(tooltip);

            const rect = event.target.getBoundingClientRect();
            const tooltipRect = tooltip.getBoundingClientRect();

            tooltip.style.left = `${rect.left + (rect.width / 2) - (tooltipRect.width / 2)}px`;
            tooltip.style.top = `${rect.top - tooltipRect.height - 8}px`;

            event.target._tooltip = tooltip;
        }

        hide(event) {
            if (event.target._tooltip) {
                event.target._tooltip.remove();
                delete event.target._tooltip;
            }
        }
    }

    // ===== PERFORMANCE MONITOR =====
    class PerformanceMonitor {
        constructor() {
            this.metrics = {
                loadTime: 0,
                fps: 0
            };
            this.init();
        }

        init() {
            // Measure page load time
            window.addEventListener('load', () => {
                const perfData = performance.timing;
                this.metrics.loadTime = perfData.loadEventEnd - perfData.navigationStart;
                
                if (window.console && console.log) {
                    console.log(`%c🚀 Dashboard loaded in ${this.metrics.loadTime}ms`, 
                        'color: #0EA5E9; font-weight: bold; font-size: 14px;');
                }
            });

            // Monitor FPS
            this.monitorFPS();
        }

        monitorFPS() {
            let lastTime = performance.now();
            let frames = 0;

            const measureFPS = () => {
                const currentTime = performance.now();
                frames++;

                if (currentTime >= lastTime + 1000) {
                    this.metrics.fps = Math.round((frames * 1000) / (currentTime - lastTime));
                    frames = 0;
                    lastTime = currentTime;
                }

                requestAnimationFrame(measureFPS);
            };

            requestAnimationFrame(measureFPS);
        }

        getMetrics() {
            return this.metrics;
        }
    }

    // ===== INITIALIZE ALL MODULES =====
    class DashboardApp {
        constructor() {
            this.modules = [];
            this.init();
        }

        init() {
            // Wait for DOM to be fully loaded
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', () => this.initializeModules());
            } else {
                this.initializeModules();
            }
        }

        initializeModules() {
            try {
                // Initialize all modules
                this.modules.push(new PageLoader());
                this.modules.push(new CounterAnimation());
                this.modules.push(new RippleEffect());
                this.modules.push(new CardAnimation());
                this.modules.push(new TableAnimation());
                this.modules.push(new SmoothScroll());
                this.modules.push(new FormEnhancement());
                this.modules.push(new Tooltip());
                this.modules.push(new PerformanceMonitor());

                // Initialize AOS if available
                if (typeof AOS !== 'undefined') {
                    AOS.init({
                        duration: 800,
                        easing: 'ease-out-cubic',
                        once: true,
                        offset: 50,
                        delay: 100
                    });
                }

                console.log('%c✨ Dashboard Enhanced UI Loaded!', 
                    'color: #10B981; font-weight: bold; font-size: 16px;');
                console.log('%cPowered by HydroBot Premium', 
                    'color: #94A3B8; font-style: italic;');
            } catch (error) {
                console.error('Error initializing dashboard modules:', error);
            }
        }

        destroy() {
            this.modules.forEach(module => {
                if (module.destroy && typeof module.destroy === 'function') {
                    module.destroy();
                }
            });
            this.modules = [];
        }
    }

    // ===== AUTO-INITIALIZE =====
    window.DashboardApp = new DashboardApp();

    // ===== EXPORT FOR MANUAL CONTROL =====
    window.HydroBotDashboard = {
        PageLoader,
        CounterAnimation,
        RippleEffect,
        CardAnimation,
        TableAnimation,
        SmoothScroll,
        FormEnhancement,
        Tooltip,
        PerformanceMonitor
    };

})();