/**
 * Services Dashboard Interactive Features
 * Enhanced user experience for CSIRT Services Management
 */

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // Initialize all interactive features
    initializeTooltips();
    initializeFormValidation();
    initializeAnimations();
    initializeTableSearch();
    initializeAutoSave();
    initializeKeyboardShortcuts();

    /**
     * Initialize Bootstrap tooltips
     */
    function initializeTooltips() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl, {
                delay: { show: 500, hide: 100 }
            });
        });
    }

    /**
     * Enhanced form validation
     */
    function initializeFormValidation() {
        const forms = document.querySelectorAll('.needs-validation');
        
        Array.prototype.slice.call(forms).forEach(function(form) {
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                    
                    // Focus on first invalid field
                    const firstInvalid = form.querySelector(':invalid');
                    if (firstInvalid) {
                        firstInvalid.focus();
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
                form.classList.add('was-validated');
            }, false);

            // Real-time validation
            const inputs = form.querySelectorAll('input, textarea');
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.checkValidity()) {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    } else {
                        this.classList.remove('is-valid');
                        this.classList.add('is-invalid');
                    }
                });
            });
        });
    }

    /**
     * Enhanced animations and interactions
     */
    function initializeAnimations() {
        // Staggered card animations
        const cards = document.querySelectorAll('.card');
        cards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });

        // Button hover effects
        const buttons = document.querySelectorAll('.btn');
        buttons.forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px) scale(1.02)';
            });
            
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Enhanced table row interactions
        const tableRows = document.querySelectorAll('.service-row');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#f8f9ff';
                this.style.transform = 'scale(1.01)';
                this.style.boxShadow = '0 4px 15px rgba(0,0,0,0.1)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
                this.style.transform = 'scale(1)';
                this.style.boxShadow = '';
            });
        });
    }

    /**
     * Table search functionality
     */
    function initializeTableSearch() {
        const searchInput = document.getElementById('serviceSearch');
        if (!searchInput) return;

        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('.service-row');
            
            tableRows.forEach(row => {
                const serviceName = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const serviceContent = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                
                if (serviceName.includes(searchTerm) || serviceContent.includes(searchTerm)) {
                    row.style.display = '';
                    row.style.animation = 'fadeInUp 0.3s ease-out';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    /**
     * Auto-save functionality for forms
     */
    function initializeAutoSave() {
        const forms = document.querySelectorAll('form[method="post"]');
        
        forms.forEach(form => {
            const inputs = form.querySelectorAll('input[type="text"], textarea, trix-editor');
            
            inputs.forEach(input => {
                input.addEventListener('input', debounce(function() {
                    saveFormData(form);
                }, 1000));
            });
        });
    }

    /**
     * Keyboard shortcuts
     */
    function initializeKeyboardShortcuts() {
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + S to save form
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                const submitButton = document.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.click();
                    showNotification('Form saved!', 'success');
                }
            }
            
            // Escape to cancel/go back
            if (e.key === 'Escape') {
                const backButton = document.querySelector('a[href*="back"], a[href="/dashboard/services"]');
                if (backButton) {
                    backButton.click();
                }
            }
        });
    }

    /**
     * Save form data to localStorage
     */
    function saveFormData(form) {
        const formData = new FormData(form);
        const data = Object.fromEntries(formData);
        const formId = form.action || window.location.pathname;
        
        localStorage.setItem(`autoSave_${formId}`, JSON.stringify({
            data: data,
            timestamp: new Date().toISOString()
        }));
        
        showNotification('Draft saved automatically', 'info', 2000);
    }

    /**
     * Load saved form data
     */
    function loadFormData(form) {
        const formId = form.action || window.location.pathname;
        const saved = localStorage.getItem(`autoSave_${formId}`);
        
        if (saved) {
            const { data, timestamp } = JSON.parse(saved);
            const savedDate = new Date(timestamp);
            const now = new Date();
            const hoursDiff = (now - savedDate) / (1000 * 60 * 60);
            
            // Only load if saved within last 24 hours
            if (hoursDiff < 24) {
                Object.keys(data).forEach(key => {
                    const input = form.querySelector(`[name="${key}"]`);
                    if (input && !input.value) {
                        input.value = data[key];
                    }
                });
                
                showNotification('Draft restored from auto-save', 'info');
            }
        }
    }

    /**
     * Enhanced delete confirmation
     */
    window.confirmDelete = function(itemName) {
        return new Promise((resolve) => {
            const modal = createConfirmModal(
                'Delete Service',
                `Are you sure you want to delete "${itemName}"? This action cannot be undone.`,
                'Delete',
                'btn-danger'
            );
            
            modal.addEventListener('confirmed', () => resolve(true));
            modal.addEventListener('cancelled', () => resolve(false));
        });
    };

    /**
     * Copy to clipboard functionality
     */
    window.copyToClipboard = function(text, button) {
        navigator.clipboard.writeText(text).then(function() {
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check me-2"></i>Copied!';
            button.classList.add('btn-success');
            
            setTimeout(function() {
                button.innerHTML = originalText;
                button.classList.remove('btn-success');
            }, 2000);
            
            showNotification('Copied to clipboard!', 'success');
        }).catch(function() {
            showNotification('Failed to copy to clipboard', 'error');
        });
    };

    /**
     * Show notification toast
     */
    function showNotification(message, type = 'info', duration = 3000) {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} position-fixed top-0 end-0 m-3`;
        toast.style.zIndex = '9999';
        toast.style.minWidth = '300px';
        toast.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-${getIconForType(type)} me-2"></i>
                ${message}
                <button type="button" class="btn-close ms-auto" onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        `;
        
        document.body.appendChild(toast);
        
        // Auto remove after duration
        setTimeout(() => {
            if (toast.parentElement) {
                toast.remove();
            }
        }, duration);
    }

    /**
     * Get icon for notification type
     */
    function getIconForType(type) {
        const icons = {
            'success': 'check-circle',
            'error': 'exclamation-circle',
            'warning': 'exclamation-triangle',
            'info': 'info-circle'
        };
        return icons[type] || 'info-circle';
    }

    /**
     * Create confirmation modal
     */
    function createConfirmModal(title, message, confirmText, confirmClass) {
        const modalHtml = `
            <div class="modal fade" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">${title}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>${message}</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn ${confirmClass}" id="confirmBtn">${confirmText}</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        const modalElement = document.createElement('div');
        modalElement.innerHTML = modalHtml;
        document.body.appendChild(modalElement.firstElementChild);
        
        const modal = new bootstrap.Modal(modalElement.firstElementChild);
        modal.show();
        
        return modalElement.firstElementChild;
    }

    /**
     * Debounce function for performance optimization
     */
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    /**
     * Load any saved form data on page load
     */
    const forms = document.querySelectorAll('form[method="post"]');
    forms.forEach(loadFormData);
});

/**
 * Enhanced Trix editor functionality
 */
document.addEventListener('trix-initialize', function(event) {
    const editor = event.target;
    
    // Add custom styling to editor
    editor.style.minHeight = '250px';
    editor.style.borderRadius = '8px';
    editor.style.transition = 'all 0.3s ease';
    
    // Enhanced focus effects
    editor.addEventListener('trix-focus', function() {
        this.style.boxShadow = '0 4px 20px rgba(102, 126, 234, 0.15)';
        this.style.transform = 'scale(1.01)';
    });
    
    editor.addEventListener('trix-blur', function() {
        this.style.boxShadow = '';
        this.style.transform = 'scale(1)';
    });
});

/**
 * Prevent file uploads in Trix editor
 */
document.addEventListener('trix-file-accept', function(e) {
    e.preventDefault();
});
