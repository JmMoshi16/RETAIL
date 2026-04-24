/**
 * SMRO Premium UI/UX Enhancement
 * Modern interactions and smooth animations
 */

(function() {
    'use strict';

    // ═══════════════════════════════════════════════════════════
    // SMOOTH SCROLL
    // ═══════════════════════════════════════════════════════════
    
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '#!') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });

    // ═══════════════════════════════════════════════════════════
    // FORM ENHANCEMENTS
    // ═══════════════════════════════════════════════════════════
    
    // Auto-focus first input in forms
    const firstInput = document.querySelector('form input:not([type="hidden"]):not([readonly])');
    if (firstInput) {
        firstInput.focus();
    }

    // Form validation feedback
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner"></span> Processing...';
                
                // Re-enable after 3 seconds as fallback
                setTimeout(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = submitBtn.dataset.originalText || 'Submit';
                }, 3000);
            }
        });
    });

    // ═══════════════════════════════════════════════════════════
    // ALERT AUTO-DISMISS
    // ═══════════════════════════════════════════════════════════
    
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-12px)';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });

    // ═══════════════════════════════════════════════════════════
    // IMAGE PREVIEW
    // ═══════════════════════════════════════════════════════════
    
    const imageInputs = document.querySelectorAll('input[type="file"][accept*="image"]');
    imageInputs.forEach(input => {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Create or update preview
                    let preview = input.parentElement.querySelector('.image-preview');
                    if (!preview) {
                        preview = document.createElement('div');
                        preview.className = 'image-preview';
                        preview.style.cssText = 'margin-top:12px;border-radius:8px;overflow:hidden;max-width:200px;';
                        input.parentElement.appendChild(preview);
                    }
                    preview.innerHTML = `<img src="${e.target.result}" style="width:100%;display:block;" alt="Preview">`;
                };
                reader.readAsDataURL(file);
            }
        });
    });

    // ═══════════════════════════════════════════════════════════
    // CONFIRM DIALOGS
    // ═══════════════════════════════════════════════════════════
    
    const deleteButtons = document.querySelectorAll('[data-confirm]');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            const message = this.dataset.confirm || 'Are you sure?';
            if (!confirm(message)) {
                e.preventDefault();
                return false;
            }
        });
    });

    // ═══════════════════════════════════════════════════════════
    // TABLE ROW HOVER EFFECTS
    // ═══════════════════════════════════════════════════════════
    
    const tableRows = document.querySelectorAll('.smro-table tbody tr, .table tbody tr');
    tableRows.forEach(row => {
        row.style.cursor = 'default';
    });

    // ═══════════════════════════════════════════════════════════
    // MOBILE SIDEBAR TOGGLE
    // ═══════════════════════════════════════════════════════════
    
    const createMobileToggle = () => {
        if (window.innerWidth <= 768) {
            const sidebar = document.querySelector('.sidebar-wrapper');
            const header = document.querySelector('.header-wrapper');
            
            if (sidebar && header && !document.querySelector('.mobile-toggle')) {
                const toggle = document.createElement('button');
                toggle.className = 'mobile-toggle';
                toggle.innerHTML = '<i class="bi bi-list"></i>';
                toggle.style.cssText = `
                    position: fixed;
                    bottom: 24px;
                    right: 24px;
                    width: 56px;
                    height: 56px;
                    border-radius: 50%;
                    background: var(--accent);
                    color: #fff;
                    border: none;
                    box-shadow: var(--shadow-xl);
                    z-index: 1000;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 24px;
                    cursor: pointer;
                    transition: var(--transition);
                `;
                
                toggle.addEventListener('click', () => {
                    sidebar.classList.toggle('open');
                    if (sidebar.classList.contains('open')) {
                        // Create overlay
                        const overlay = document.createElement('div');
                        overlay.className = 'sidebar-overlay';
                        overlay.style.cssText = `
                            position: fixed;
                            top: 0;
                            left: 0;
                            right: 0;
                            bottom: 0;
                            background: var(--bg-overlay);
                            z-index: 999;
                        `;
                        overlay.addEventListener('click', () => {
                            sidebar.classList.remove('open');
                            overlay.remove();
                        });
                        document.body.appendChild(overlay);
                    } else {
                        const overlay = document.querySelector('.sidebar-overlay');
                        if (overlay) overlay.remove();
                    }
                });
                
                document.body.appendChild(toggle);
            }
        }
    };

    // ═══════════════════════════════════════════════════════════
    // TOOLTIPS
    // ═══════════════════════════════════════════════════════════
    
    const tooltipElements = document.querySelectorAll('[title]');
    tooltipElements.forEach(el => {
        el.addEventListener('mouseenter', function() {
            const title = this.getAttribute('title');
            if (title) {
                this.setAttribute('data-title', title);
                this.removeAttribute('title');
                
                const tooltip = document.createElement('div');
                tooltip.className = 'custom-tooltip';
                tooltip.textContent = title;
                tooltip.style.cssText = `
                    position: absolute;
                    background: var(--text-primary);
                    color: #fff;
                    padding: 6px 12px;
                    border-radius: 6px;
                    font-size: 12px;
                    font-weight: 500;
                    white-space: nowrap;
                    z-index: 10000;
                    pointer-events: none;
                    box-shadow: var(--shadow-lg);
                `;
                
                document.body.appendChild(tooltip);
                
                const rect = this.getBoundingClientRect();
                tooltip.style.top = (rect.top - tooltip.offsetHeight - 8) + 'px';
                tooltip.style.left = (rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2)) + 'px';
                
                this.tooltipElement = tooltip;
            }
        });
        
        el.addEventListener('mouseleave', function() {
            if (this.tooltipElement) {
                this.tooltipElement.remove();
                this.tooltipElement = null;
            }
            const dataTitle = this.getAttribute('data-title');
            if (dataTitle) {
                this.setAttribute('title', dataTitle);
            }
        });
    });

    // ═══════════════════════════════════════════════════════════
    // INITIALIZE
    // ═══════════════════════════════════════════════════════════
    
    window.addEventListener('load', () => {
        createMobileToggle();
    });

    window.addEventListener('resize', () => {
        const toggle = document.querySelector('.mobile-toggle');
        if (window.innerWidth > 768 && toggle) {
            toggle.remove();
            const overlay = document.querySelector('.sidebar-overlay');
            if (overlay) overlay.remove();
        } else if (window.innerWidth <= 768 && !toggle) {
            createMobileToggle();
        }
    });

    // ═══════════════════════════════════════════════════════════
    // KEYBOARD SHORTCUTS
    // ═══════════════════════════════════════════════════════════
    
    document.addEventListener('keydown', (e) => {
        // Ctrl/Cmd + K for search (if search exists)
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            const searchInput = document.querySelector('input[type="search"]');
            if (searchInput) searchInput.focus();
        }
        
        // ESC to close modals/overlays
        if (e.key === 'Escape') {
            const overlay = document.querySelector('.sidebar-overlay');
            if (overlay) {
                overlay.click();
            }
        }
    });

    console.log('✨ SMRO Premium UI/UX loaded');
})();
