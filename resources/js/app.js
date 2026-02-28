import './bootstrap';
import './form-utils';

// Initialize Toast on page load
document.addEventListener('DOMContentLoaded', () => {
    // Toast is initialized via the blade component
    // This file handles global JS functionality
});

// Global keyboard shortcuts
document.addEventListener('keydown', (e) => {
    // Ctrl/Cmd + K for global search
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        const searchInput = document.querySelector('#globalSearch');
        if (searchInput) {
            searchInput.focus();
        }
    }

    // Ctrl/Cmd + / for keyboard shortcuts help (future feature)
    if ((e.ctrlKey || e.metaKey) && e.key === '/') {
        e.preventDefault();
        // Open keyboard shortcuts modal (to be implemented)
    }
});
