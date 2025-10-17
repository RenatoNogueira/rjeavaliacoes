/**
 * Global JavaScript for modals and common functionality
 * This file should be included in the main layout
 */

// Initialize client delete modal when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔄 Global modals initializing...');
    
    // Wait a bit for all scripts to load
    setTimeout(() => {
        // Check for delete buttons on the page
        const deleteButtons = document.querySelectorAll('[data-delete-client]');
        console.log('📍 Found', deleteButtons.length, 'delete buttons');
        
        if (deleteButtons.length > 0) {
            
            // Check if client-delete-modal.js is already loaded
            if (typeof ClientDeleteModal === 'undefined') {
                console.log('📥 Loading client delete modal script...');
                // Dynamically load the client delete modal script
                const script = document.createElement('script');
                script.src = '/DRM/public/js/client-delete-modal.js';
                script.onload = function() {
                    console.log('✅ Client delete modal loaded dynamically');
                };
                script.onerror = function() {
                    console.error('❌ Failed to load client delete modal');
                    // Fallback: create basic modal functionality
                    createBasicDeleteModal();
                };
                document.head.appendChild(script);
            } else {
                console.log('♻️ Client delete modal already loaded, initializing...');
                new ClientDeleteModal();
            }
        } else {
            console.log('ℹ️ No delete buttons found on this page');
        }
    }, 500);
    
    
    // Add CSRF token to meta tag if it doesn't exist
    if (!document.querySelector('meta[name="csrf-token"]')) {
        // Try to get CSRF token from any existing form
        const existingToken = document.querySelector('input[name="csrf_token"]');
        if (existingToken) {
            const meta = document.createElement('meta');
            meta.name = 'csrf-token';
            meta.content = existingToken.value;
            document.head.appendChild(meta);
        }
    }
    
    // Global error handler for AJAX requests
    window.addEventListener('unhandledrejection', function(event) {
        console.error('Unhandled promise rejection:', event.reason);
    });
});

// Utility function to show toast notifications
window.showToast = function(message, type = 'info') {
    const bgColor = type === 'success' ? 'bg-green-600' : 'bg-red-600';
    const icon = type === 'success' ? 'check-circle' : 'exclamation-circle';
    
    const toastHTML = `
        <div class="${bgColor} text-white px-4 py-3 rounded-lg shadow-lg mb-2 max-w-sm transform translate-x-full transition-transform duration-300 ease-in-out" role="alert">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-${icon} mr-2"></i>
                    <span class="text-sm font-medium">${message}</span>
                </div>
                <button type="button" class="text-white hover:text-gray-300 ml-4 transition-colors" onclick="this.parentElement.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    `;

    // Add toast container if it doesn't exist
    let toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        toastContainer.className = 'fixed top-4 right-4 z-50 flex flex-col items-end';
        document.body.appendChild(toastContainer);
    }

    // Add toast to container
    toastContainer.insertAdjacentHTML('beforeend', toastHTML);
    
    // Animate toast in
    const toastElement = toastContainer.lastElementChild;
    setTimeout(() => {
        toastElement.classList.remove('translate-x-full');
        toastElement.classList.add('translate-x-0');
    }, 100);
    
    // Auto-remove after 4 seconds
    setTimeout(() => {
        if (toastElement.parentNode) {
            toastElement.classList.add('translate-x-full');
            setTimeout(() => toastElement.remove(), 300);
        }
    }, 4000);
};

// Fallback modal for when main script fails to load
function createBasicDeleteModal() {
    console.log('🔨 Creating basic fallback modal...');
    
    // Add click listeners to delete buttons
    document.addEventListener('click', function(e) {
        if (e.target.matches('[data-delete-client]') || e.target.closest('[data-delete-client]')) {
            e.preventDefault();
            
            const button = e.target.matches('[data-delete-client]') ? e.target : e.target.closest('[data-delete-client]');
            const clientId = button.getAttribute('data-delete-client');
            const clientName = button.getAttribute('data-client-name') || 'este cliente';
            
            // Simple confirm dialog
            const confirmed = confirm(
                'Tem certeza que deseja excluir ' + clientName + '?\n\n' +
                'Esta ação não pode ser desfeita e removerá:\n' +
                '- Todos os dados do cliente\n' +
                '- Todas as avaliações relacionadas\n' +
                '- Todos os agendamentos relacionados\n' +
                '- Todos os treinos relacionados'
            );
            
            if (confirmed) {
                // Redirect to delete page
                window.location.href = '/DRM/clients/' + clientId + '/delete';
            }
        }
    });
}

// Debug function to test the modal
window.testDeleteModal = function() {
    // Create a fake delete button for testing
    const testButton = document.createElement('button');
    testButton.setAttribute('data-delete-client', '999');
    testButton.setAttribute('data-client-name', 'Cliente Teste');
    testButton.setAttribute('data-client-email', 'teste@exemplo.com');
    testButton.setAttribute('data-client-phone', '(11) 99999-9999');
    testButton.setAttribute('data-client-photo', '');
    
    // Trigger the click event
    testButton.click();
    
    console.log('Teste do modal executado');
};