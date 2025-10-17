/**
 * JavaScript para Modal de Exclusão de Clientes
 */

class ClientDeleteModal {
    constructor() {
        this.modal = null;
        this.currentClientId = null;
        this.csrfToken = null;
        this.init();
    }

    init() {
        this.createModal();
        this.bindEvents();
        this.getCsrfToken();
    }

    getCsrfToken() {
        // Get CSRF token from meta tag or existing form
        const metaToken = document.querySelector('meta[name="csrf-token"]');
        if (metaToken) {
            this.csrfToken = metaToken.getAttribute('content');
        } else {
            // Fallback: get from any existing form
            const existingToken = document.querySelector('input[name="csrf_token"]');
            if (existingToken) {
                this.csrfToken = existingToken.value;
            }
        }
    }

    createModal() {
        const modalHTML = `
            <div id="deleteClientModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4 hidden transition-all duration-300">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-4 transform scale-95 transition-all duration-300" id="modalContent">
                    <!-- Header -->
                    <div class="bg-red-600 text-white px-6 py-4 rounded-t-lg">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold flex items-center">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                Confirmar Exclusão
                            </h3>
                            <button type="button" class="text-white hover:text-gray-300 transition-colors" id="closeModal">
                                <i class="fas fa-times text-xl"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="px-6 py-4">
                        <!-- Warning Alert -->
                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-warning text-yellow-600 mr-2"></i>
                                <span class="text-yellow-800"><strong>Atenção!</strong> Esta ação não pode ser desfeita.</span>
                            </div>
                        </div>

                        <!-- Client Info -->
                        <div class="flex items-start mb-4">
                            <div class="flex-shrink-0 mr-4">
                                <div id="clientPhoto" class="text-center">
                                    <!-- Photo will be loaded here -->
                                </div>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-red-600 font-semibold mb-2">
                                    Tem certeza que deseja excluir o cliente <strong id="clientName" class="text-red-700"></strong>?
                                </h4>
                                <div id="clientInfo" class="text-sm text-gray-600 dark:text-gray-400">
                                    <!-- Client info will be loaded here -->
                                </div>
                            </div>
                        </div>

                        <!-- Info Alert -->
                        <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
                            <h5 class="text-blue-800 font-medium mb-2 flex items-center">
                                <i class="fas fa-info-circle mr-2"></i> O que será excluído:
                            </h5>
                            <ul class="text-blue-700 text-sm space-y-1 ml-4">
                                <li>• Dados pessoais do cliente</li>
                                <li>• Todas as avaliações físicas relacionadas</li>
                                <li>• Todos os agendamentos relacionados</li>
                                <li>• Todos os treinos relacionados</li>
                                <li>• Foto do perfil (se houver)</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 rounded-b-lg flex justify-end space-x-3">
                        <button type="button" class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors dark:bg-gray-600 dark:text-white dark:border-gray-500 dark:hover:bg-gray-500" id="cancelDelete">
                            <i class="fas fa-times mr-1"></i>
                            Cancelar
                        </button>
                        <button type="button" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed" id="confirmDeleteBtn">
                            <i class="fas fa-trash-alt mr-1"></i>
                            <span class="btn-text">Sim, Excluir Cliente</span>
                            <div class="inline-block ml-2 hidden" id="deleteSpinner">
                                <div class="animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></div>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        `;

        // Add modal to body
        document.body.insertAdjacentHTML('beforeend', modalHTML);

        // Initialize native modal
        this.modal = {
            show: () => this.showNativeModal(),
            hide: () => this.hideNativeModal()
        };

        // Bind close events
        document.getElementById('closeModal').addEventListener('click', () => this.modal.hide());
        document.getElementById('cancelDelete').addEventListener('click', () => this.modal.hide());

        // Close modal when clicking outside
        document.getElementById('deleteClientModal').addEventListener('click', (e) => {
            if (e.target.id === 'deleteClientModal') {
                this.modal.hide();
            }
        });

        // Close modal with ESC key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !document.getElementById('deleteClientModal').classList.contains('hidden')) {
                this.modal.hide();
            }
        });
    }

    showNativeModal() {
        const modal = document.getElementById('deleteClientModal');
        const content = document.getElementById('modalContent');

        modal.classList.remove('hidden');
        setTimeout(() => {
            content.classList.remove('scale-95');
            content.classList.add('scale-100');
        }, 10);
    }

    hideNativeModal() {
        const modal = document.getElementById('deleteClientModal');
        const content = document.getElementById('modalContent');

        content.classList.remove('scale-100');
        content.classList.add('scale-95');

        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    bindEvents() {
        // Bind click events to delete buttons
        document.addEventListener('click', (e) => {
            if (e.target.matches('[data-delete-client]') || e.target.closest('[data-delete-client]')) {
                e.preventDefault();
                const button = e.target.matches('[data-delete-client]') ? e.target : e.target.closest('[data-delete-client]');
                const clientId = button.getAttribute('data-delete-client');
                this.showModal(clientId, button);
            }
        });

        // Bind confirm delete button
        document.addEventListener('click', (e) => {
            if (e.target.matches('#confirmDeleteBtn')) {
                this.confirmDelete();
            }
        });
    }

    async showModal(clientId, triggerButton) {
        this.currentClientId = clientId;

        // Get client data from button attributes or fetch from server
        const clientName = triggerButton.getAttribute('data-client-name') || 'Cliente';
        const clientEmail = triggerButton.getAttribute('data-client-email') || '';
        const clientPhone = triggerButton.getAttribute('data-client-phone') || '';
        const clientPhoto = triggerButton.getAttribute('data-client-photo') || '';

        // Update modal content
        document.getElementById('clientName').textContent = clientName;

        // Update client info
        const clientInfo = document.getElementById('clientInfo');
        clientInfo.innerHTML = `
            <p class="mb-1"><strong>Email:</strong> ${clientEmail || 'Não informado'}</p>
            <p class="mb-1"><strong>Telefone:</strong> ${clientPhone || 'Não informado'}</p>
            <p class="mb-0"><strong>ID:</strong> ${clientId}</p>
        `;

        // Update client photo
        const photoContainer = document.getElementById('clientPhoto');
        if (clientPhoto) {
            photoContainer.innerHTML = `
                <img src="/DRM/public/uploads/${clientPhoto}"
                     alt="Foto de ${clientName}"
                     class="w-16 h-16 rounded-full object-cover border-2 border-white shadow-md">
            `;
        } else {
            photoContainer.innerHTML = `
                <div class="w-16 h-16 rounded-full bg-gray-400 flex items-center justify-center border-2 border-white shadow-md">
                    <i class="fas fa-user text-white text-xl"></i>
                </div>
            `;
        }

        // Show modal
        this.modal.show();
    }

    async confirmDelete() {
        if (!this.currentClientId) return;

        const confirmBtn = document.getElementById('confirmDeleteBtn');
        const btnText = confirmBtn.querySelector('.btn-text');
        const spinner = document.getElementById('deleteSpinner');

        // Show loading state
        confirmBtn.disabled = true;
        btnText.textContent = 'Excluindo...';
        spinner.classList.remove('hidden');

        try {
            console.log('=== INICIANDO EXCLUSÃO ===');
            console.log('Cliente ID:', this.currentClientId);
            console.log('CSRF Token:', this.csrfToken);

            // Build URL based on current path structure
            let url;
            const currentPath = window.location.pathname;
            if (currentPath.includes('/DRM/')) {
                url = `/DRM/clients/${this.currentClientId}/delete`;
            } else {
                url = `clients/${this.currentClientId}/delete`;
            }

            console.log('URL construída:', url);
            console.log('Usando método POST com headers:', {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            });
            console.log('Body da requisição:', JSON.stringify({
                csrf_token: this.csrfToken || this.generateFallbackToken()
            }));

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    csrf_token: this.csrfToken || this.generateFallbackToken()
                })
            });

            console.log('Resposta recebida:', response.status, response.statusText);

            if (response.ok) {
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/json')) {
                    const result = await response.json();
                    console.log('JSON resultado:', result);

                    if (result.success) {
                        // Hide modal
                        this.modal.hide();

                        // Show success message
                        this.showSuccessMessage('Cliente excluído com sucesso!');

                        // Remove client from current page or reload
                        this.removeClientFromPage(this.currentClientId);
                    } else {
                        this.showErrorMessage(result.message || 'Erro ao excluir cliente');
                    }
                } else {
                    // Not JSON response, probably HTML error page
                    const text = await response.text();
                    console.error('Resposta não-JSON:', text);
                    this.showErrorMessage('Erro no servidor - resposta inválida');
                }
            } else {
                const errorText = await response.text();
                console.error('Erro HTTP:', response.status, errorText);
                throw new Error(`Erro ${response.status}: ${response.statusText}`);
            }
        } catch (error) {
            console.error('Erro ao excluir cliente:', error);
            this.showErrorMessage('Erro ao excluir cliente. Tente novamente.');
        } finally {
            // Reset button state
            confirmBtn.disabled = false;
            btnText.textContent = 'Sim, Excluir Cliente';
            spinner.classList.add('hidden');
        }
    }

    generateFallbackToken() {
        // Generate a simple fallback token (not secure, but better than nothing)
        return btoa(Date.now().toString()).substr(0, 32);
    }

    removeClientFromPage(clientId) {
        // Try to remove client card from current page
        const clientCard = document.querySelector(`[data-client-id="${clientId}"]`);
        if (clientCard) {
            clientCard.style.transition = 'all 0.3s ease';
            clientCard.style.opacity = '0';
            clientCard.style.transform = 'scale(0.8)';

            setTimeout(() => {
                clientCard.remove();

                // Check if page is now empty
                const remainingClients = document.querySelectorAll('[data-client-id]');
                if (remainingClients.length === 0) {
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                }
            }, 300);
        } else {
            // If we can't find the client element, just reload the page
            setTimeout(() => {
                if (window.location.pathname.includes('/clients/')) {
                    // If we're on a client detail page, go back to list
                    window.location.href = '/DRM/clients';
                } else {
                    window.location.reload();
                }
            }, 1500);
        }
    }

    showSuccessMessage(message) {
        this.showToast(message, 'success');
    }

    showErrorMessage(message) {
        this.showToast(message, 'error');
    }

    showToast(message, type = 'info') {
        // Create toast notification with Tailwind CSS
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
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new ClientDeleteModal();
});