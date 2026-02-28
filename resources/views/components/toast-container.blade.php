@props([
    'position' => 'top-right',
])

@php
    $positionClasses = [
        'top-right' => 'top-4 right-4',
        'top-left' => 'top-4 left-4',
        'bottom-right' => 'bottom-4 right-4',
        'bottom-left' => 'bottom-4 left-4',
        'top-center' => 'top-4 left-1/2 -translate-x-1/2',
        'bottom-center' => 'bottom-4 left-1/2 -translate-x-1/2',
    ][$position] ?? 'top-4 right-4';
@endphp

<div id="toast-container" 
     class="fixed {{ $positionClasses }} z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-none">
    {{-- Toasts will be inserted here dynamically --}}
</div>

@push('scripts')
<script>
const Toast = {
    container: null,
    
    init() {
        this.container = document.getElementById('toast-container');
    },
    
    show(message, type = 'info', options = {}) {
        if (!this.container) {
            this.init();
        }
        
        const {
            duration = 5000,
            title = null,
            dismissible = true,
            icon = true
        } = options;
        
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto transform transition-all duration-300 ease-out translate-x-full opacity-0`;
        toast.innerHTML = this.getToastHTML(message, type, title, dismissible, icon);
        
        this.container.appendChild(toast);
        
        // Animate in
        requestAnimationFrame(() => {
            toast.classList.remove('translate-x-full', 'opacity-0');
        });
        
        // Auto dismiss
        if (duration > 0) {
            setTimeout(() => {
                this.dismiss(toast);
            }, duration);
        }
        
        // Dismissible
        if (dismissible) {
            const closeBtn = toast.querySelector('[data-toast-close]');
            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    this.dismiss(toast);
                });
            }
        }
        
        return toast;
    },
    
    success(message, options = {}) {
        return this.show(message, 'success', options);
    },
    
    error(message, options = {}) {
        return this.show(message, 'error', options);
    },
    
    warning(message, options = {}) {
        return this.show(message, 'warning', options);
    },
    
    info(message, options = {}) {
        return this.show(message, 'info', options);
    },
    
    dismiss(toast) {
        toast.classList.add('translate-x-full', 'opacity-0');
        setTimeout(() => {
            toast.remove();
        }, 300);
    },
    
    clearAll() {
        if (this.container) {
            this.container.innerHTML = '';
        }
    },
    
    getToastHTML(message, type, title, dismissible, showIcon) {
        const config = {
            success: {
                bg: 'bg-white dark:bg-gray-800',
                border: 'border-green-500',
                icon: `<svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>`,
                title: 'Success'
            },
            error: {
                bg: 'bg-white dark:bg-gray-800',
                border: 'border-red-500',
                icon: `<svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>`,
                title: 'Error'
            },
            warning: {
                bg: 'bg-white dark:bg-gray-800',
                border: 'border-yellow-500',
                icon: `<svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>`,
                title: 'Warning'
            },
            info: {
                bg: 'bg-white dark:bg-gray-800',
                border: 'border-blue-500',
                icon: `<svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>`,
                title: 'Info'
            }
        };
        
        const { bg, border, icon: iconSvg, title: defaultTitle } = config[type] || config.info;
        
        return `
            <div class="${bg} border-l-4 ${border} rounded-lg shadow-lg p-4 flex items-start gap-3">
                ${showIcon ? `<div class="flex-shrink-0">${iconSvg}</div>` : ''}
                <div class="flex-1 min-w-0">
                    ${title ? `<p class="text-sm font-semibold text-gray-900 dark:text-white">${title}</p>` : ''}
                    <p class="text-sm text-gray-600 dark:text-gray-300 ${title ? 'mt-0.5' : ''}">${message}</p>
                </div>
                ${dismissible ? `
                    <button data-toast-close class="flex-shrink-0 text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                ` : ''}
            </div>
        `;
    }
};

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    Toast.init();
    
    // Show flash messages as toasts
    @if(session('success'))
        Toast.success('{{ session('success') }}');
    @endif
    
    @if(session('error'))
        Toast.error('{{ session('error') }}');
    @endif
    
    @if(session('warning'))
        Toast.warning('{{ session('warning') }}');
    @endif
    
    @if(session('info'))
        Toast.info('{{ session('info') }}');
    @endif
});
</script>
@endpush
