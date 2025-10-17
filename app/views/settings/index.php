<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100 mb-8">Configurações</h1>

        <?php if ($flash_message && $flash_message['type'] === 'success'): ?>
            <div
                class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 dark:bg-green-900/20 dark:border-green-500 dark:text-green-400">
                <i class="fas fa-check-circle mr-2"></i>
                <?= htmlspecialchars($flash_message['message']) ?>
            </div>
        <?php endif; ?>

        <?php if ($flash_message && $flash_message['type'] === 'error'): ?>
            <div
                class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 dark:bg-red-900/20 dark:border-red-500 dark:text-red-400">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?= htmlspecialchars($flash_message['message']) ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Menu de navegação -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-medium text-gray-800 dark:text-gray-200 mb-4">Seções</h3>
                    <nav class="space-y-2">
                        <a href="#profile" onclick="showSection('profile')"
                            class="nav-item active flex items-center px-3 py-2 text-sm font-medium rounded-lg">
                            <i class="fas fa-user mr-3"></i> Perfil
                        </a>
                        <a href="#system" onclick="showSection('system')"
                            class="nav-item flex items-center px-3 py-2 text-sm font-medium rounded-lg">
                            <i class="fas fa-cog mr-3"></i> Sistema
                        </a>
                        <a href="#security" onclick="showSection('security')"
                            class="nav-item flex items-center px-3 py-2 text-sm font-medium rounded-lg">
                            <i class="fas fa-shield-alt mr-3"></i> Segurança
                        </a>
                        <a href="#backup" onclick="showSection('backup')"
                            class="nav-item flex items-center px-3 py-2 text-sm font-medium rounded-lg">
                            <i class="fas fa-download mr-3"></i> Backup
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Conteúdo das configurações -->
            <div class="lg:col-span-2">
                <!-- Seção Perfil -->
                <div id="profile-section" class="settings-section">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-6">
                            <i class="fas fa-user mr-2 text-blue-600"></i> Configurações de Perfil
                        </h2>

                        <form method="POST" action="<?= Router::url('/settings/profile') ?>"
                            enctype="multipart/form-data">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">

                            <div class="space-y-4">
                                <!-- Foto de perfil interativa -->
                                <div class="text-center">
                                    <div class="relative inline-block">
                                        <div id="profile-photo-container" class="relative cursor-pointer group"
                                            onclick="triggerPhotoUpload()">
                                            <?php if ($user->foto): ?>
                                                <!-- QUANDO TEM FOTO: Mostrar imagem como background -->
                                                <div id="photo-placeholder"
                                                    class="w-32 h-32 rounded-full bg-cover bg-center border-4 border-gray-200 dark:border-gray-600 transition-all duration-300 group-hover:border-blue-400 group-hover:shadow-lg"
                                                    style="background-image: url('./public/uploads/<?= $user->foto ?>')">
                                                    <!-- Overlay para hover -->
                                                    <div
                                                        class="w-full h-full rounded-full bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all duration-300 flex items-center justify-center">
                                                        <div
                                                            class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 text-center">
                                                            <i class="fas fa-camera text-white text-xl mb-1"></i>
                                                            <p class="text-white text-xs font-medium">Alterar foto</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <!-- QUANDO NÃO TEM FOTO: Placeholder padrão -->
                                                <div id="photo-placeholder"
                                                    class="w-32 h-32 rounded-full bg-gradient-to-br from-gray-200 to-gray-300 dark:from-gray-700 dark:to-gray-800 flex items-center justify-center border-4 border-gray-300 dark:border-gray-600 transition-all duration-300 group-hover:border-blue-400 group-hover:shadow-lg">
                                                    <i class="fas fa-user text-3xl text-gray-400 dark:text-gray-500"></i>
                                                </div>

                                                <!-- Overlay de hover (apenas quando não tem foto) -->
                                                <div
                                                    class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 rounded-full transition-all duration-300 flex items-center justify-center">
                                                    <div
                                                        class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 text-center">
                                                        <i class="fas fa-camera text-white text-xl mb-1"></i>
                                                        <p class="text-white text-xs font-medium">Adicionar foto</p>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Botão de remover foto (se existir) -->
                                        <?php if ($user->foto): ?>
                                            <button type="button" id="remove-photo-btn" onclick="removePhoto()"
                                                class="absolute -top-2 -right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm transition-colors duration-200 shadow-lg z-10">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Input de arquivo oculto -->
                                    <input type="file" id="hidden-photo-input" name="foto" accept="image/*"
                                        class="hidden" onchange="handlePhotoSelect(event)">

                                    <!-- Texto informativo -->
                                    <div class="mt-4">
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Clique na foto para alterar
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">JPG, PNG ou GIF -
                                            Máximo 5MB</p>
                                    </div>

                                    <!-- Preview da nova imagem -->
                                    <div id="photo-preview" class="mt-4 hidden">
                                        <div
                                            class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                                            <p class="text-sm font-medium text-blue-800 dark:text-blue-300 mb-3">
                                                <i class="fas fa-eye mr-2"></i>Prévia da nova foto:
                                            </p>
                                            <div class="flex items-center justify-center space-x-4">
                                                <div id="preview-image"
                                                    class="w-20 h-20 rounded-full bg-cover bg-center border-2 border-blue-300">
                                                </div>
                                                <div class="text-left">
                                                    <p id="file-info" class="text-xs text-blue-700 dark:text-blue-300">
                                                    </p>
                                                    <button type="button" onclick="cancelPhotoSelection()"
                                                        class="text-xs text-red-600 hover:text-red-800 mt-1 flex items-center">
                                                        <i class="fas fa-times mr-1"></i>Cancelar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label for="nome"
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Nome Completo
                                    </label>
                                    <input type="text" id="nome" name="nome"
                                        value="<?= htmlspecialchars($user->nome) ?>"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                </div>

                                <div>
                                    <label for="email"
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Email
                                    </label>
                                    <input type="email" id="email" name="email"
                                        value="<?= htmlspecialchars($user->email) ?>"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                </div>

                                <div>
                                    <label for="telefone"
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Telefone
                                    </label>
                                    <input type="tel" id="telefone" name="telefone"
                                        value="<?= htmlspecialchars($user->telefone ?? '') ?>"
                                        placeholder="(11) 99999-9999"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                </div>


                                <div class="pt-4">
                                    <button type="submit"
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium">
                                        <i class="fas fa-save mr-2"></i> Salvar Perfil
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Seção Sistema -->
                <div id="system-section" class="settings-section hidden">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-6">
                            <i class="fas fa-cog mr-2 text-green-600"></i> Configurações do Sistema
                        </h2>

                        <form method="POST" action="<?= Router::url('/settings/system') ?>">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">

                            <div class="space-y-4">
                                <div>
                                    <label for="app_name"
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Nome do Sistema
                                    </label>
                                    <input type="text" id="app_name" name="app_name"
                                        value="Sistema de Avaliações Físicas"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                </div>

                                <div>
                                    <label for="timezone"
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Fuso Horário
                                    </label>
                                    <select id="timezone" name="timezone"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                        <option value="America/Sao_Paulo" selected>América/São Paulo (BRT)</option>
                                        <option value="America/Manaus">América/Manaus (AMT)</option>
                                        <option value="America/Fortaleza">América/Fortaleza (BRT)</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="debug_mode" value="1"
                                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Modo de Debug</span>
                                    </label>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                        Exibir erros detalhados (apenas para desenvolvimento)
                                    </p>
                                </div>

                                <div class="pt-4">
                                    <button type="submit"
                                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-medium">
                                        <i class="fas fa-save mr-2"></i> Salvar Configurações
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Seção Segurança -->
                <div id="security-section" class="settings-section hidden">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-6">
                            <i class="fas fa-shield-alt mr-2 text-red-600"></i> Configurações de Segurança
                        </h2>

                        <form method="POST" action="<?= Router::url('/settings/password') ?>">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">

                            <div class="space-y-4">
                                <div>
                                    <label for="current_password"
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Senha Atual
                                    </label>
                                    <input type="password" id="current_password" name="current_password" required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                </div>

                                <div>
                                    <label for="new_password"
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Nova Senha
                                    </label>
                                    <input type="password" id="new_password" name="new_password" required minlength="6"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                </div>

                                <div>
                                    <label for="confirm_password"
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Confirmar Nova Senha
                                    </label>
                                    <input type="password" id="confirm_password" name="confirm_password" required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                </div>

                                <div class="pt-4">
                                    <button type="submit"
                                        class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg font-medium">
                                        <i class="fas fa-key mr-2"></i> Alterar Senha
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Seção Backup -->
                <div id="backup-section" class="settings-section hidden">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-6">
                            <i class="fas fa-download mr-2 text-purple-600"></i> Backup dos Dados
                        </h2>

                        <div class="space-y-4">
                            <div
                                class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                                <div class="flex items-start">
                                    <i class="fas fa-info-circle text-blue-600 mt-0.5 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-blue-800 dark:text-blue-200">Backup de Segurança
                                        </h4>
                                        <p class="text-sm text-blue-700 dark:text-blue-300 mt-1">
                                            Faça backup regularmente dos seus dados para evitar perda de informações
                                            importantes.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <a href="<?= Router::url('/settings/backup/database') ?>"
                                    class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg hover:border-blue-500 transition-colors pointer-events-none opacity-60 cursor-not-allowed">
                                    <div class="text-center">
                                        <i class="fas fa-database text-2xl text-gray-400 dark:text-gray-500 mb-2"></i>

                                        <!-- Ícone de bloqueio sobreposto -->
                                        <span class="absolute top-0 right-1 text-red-400 dark:text-red-500">
                                            <i class="fas fa-lock text-xs"></i>
                                        </span>

                                        <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Backup do
                                            Banco</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Exportar dados SQLite
                                        </div>
                                        <div class="mt-1 text-[11px] text-red-500 dark:text-red-400 font-medium">
                                            Função desativada
                                        </div>
                                    </div>
                                </a>

                                <a href="<?= Router::url('/settings/backup/files') ?>"
                                    class="flex items-center justify-center p-4 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg hover:border-blue-500 transition-colors pointer-events-none opacity-60 cursor-not-allowed">
                                    <div class="text-center">
                                        <i class="fas fa-folder text-2xl text-gray-400 dark:text-gray-500 mb-2"></i>
                                        <!-- Ícone de bloqueio sobreposto -->
                                        <span class="absolute top-0 right-1 text-red-400 dark:text-red-500">
                                            <i class="fas fa-lock text-xs"></i>
                                        </span>
                                        <div class="text-sm font-medium text-gray-700 dark:text-gray-300">Backup de
                                            Arquivos</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Fotos e documentos</div>
                                        <div class="mt-1 text-[11px] text-red-500 dark:text-red-400 font-medium">
                                            Função desativada
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .nav-item {
        color: rgb(107, 114, 128);
        transition: all 0.2s;
    }

    .nav-item:hover,
    .nav-item.active {
        color: rgb(59, 130, 246);
        background-color: rgb(239, 246, 255);
    }

    .dark .nav-item:hover,
    .dark .nav-item.active {
        color: rgb(147, 197, 253);
        background-color: rgba(59, 130, 246, 0.1);
    }
</style>

<script>
    function showSection(sectionId) {
        // Esconder todas as seções
        const sections = document.querySelectorAll('.settings-section');
        sections.forEach(section => section.classList.add('hidden'));

        // Mostrar seção selecionada
        document.getElementById(sectionId + '-section').classList.remove('hidden');

        // Atualizar navegação
        const navItems = document.querySelectorAll('.nav-item');
        navItems.forEach(item => item.classList.remove('active'));

        const activeItem = document.querySelector(`[onclick="showSection('${sectionId}')"]`);
        if (activeItem) {
            activeItem.classList.add('active');
        }
    }

    // Validação de senha
    const confirmPasswordField = document.getElementById('confirm_password');
    if (confirmPasswordField) {
        confirmPasswordField.addEventListener('blur', function() {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = this.value;

            if (newPassword !== confirmPassword) {
                this.setCustomValidity('As senhas não coincidem');
                this.reportValidity();
            } else {
                this.setCustomValidity('');
            }
        });
    }

    // Máscara de telefone
    const telefoneField = document.getElementById('telefone');
    if (telefoneField) {
        telefoneField.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');

            if (value.length > 0) {
                if (value.length <= 10) {
                    // (xx) xxxx-xxxx
                    value = value.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
                    value = value.replace(/(\d{2})(\d{4})(\d{1,4})/, '($1) $2-$3');
                    value = value.replace(/(\d{2})(\d{1,4})/, '($1) $2');
                    value = value.replace(/(\d{1,2})/, '($1');
                } else {
                    // (xx) 9xxxx-xxxx
                    value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
                    value = value.replace(/(\d{2})(\d{5})(\d{1,4})/, '($1) $2-$3');
                    value = value.replace(/(\d{2})(\d{1,5})/, '($1) $2');
                    value = value.replace(/(\d{1,2})/, '($1');
                }
            }

            this.value = value;
        });
    }

    // ========================================
    // SISTEMA INTERATIVO DE UPLOAD DE FOTO
    // ========================================

    // Abrir seletor de arquivo
    function triggerPhotoUpload() {
        document.getElementById('hidden-photo-input').click();
    }

    // Lidar com seleção de foto
    function handlePhotoSelect(event) {
        const file = event.target.files[0];
        const previewDiv = document.getElementById('photo-preview');
        const previewImg = document.getElementById('preview-image');
        const fileInfo = document.getElementById('file-info');

        if (!file) return;

        // Verificar se é imagem
        if (!file.type.startsWith('image/')) {
            alert('❌ Por favor, selecione apenas arquivos de imagem (JPG, PNG, GIF)');
            event.target.value = '';
            return;
        }

        // Verificar tamanho (5MB)
        if (file.size > 5 * 1024 * 1024) {
            alert('❌ Arquivo muito grande! Tamanho máximo: 5MB\nTamanho atual: ' + (file.size / (1024 * 1024)).toFixed(1) +
                'MB');
            event.target.value = '';
            return;
        }

        // Mostrar preview
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.style.backgroundImage = `url('${e.target.result}')`;
            fileInfo.textContent = `📁 ${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
            previewDiv.classList.remove('hidden');
            showNotification('✅ Foto selecionada! Clique em "Salvar Perfil" para confirmar.', 'success');
        };
        reader.readAsDataURL(file);
    }

    // Remover foto atual
    function removePhoto() {
        if (!confirm('🗑️ Tem certeza que deseja remover sua foto de perfil?')) {
            return;
        }

        const photoPlaceholder = document.getElementById('photo-placeholder');
        const removeBtn = document.getElementById('remove-photo-btn');
        const profileContainer = document.getElementById('profile-photo-container');

        // Criar novo placeholder sem foto
        const newPlaceholder = document.createElement('div');
        newPlaceholder.id = 'photo-placeholder';
        newPlaceholder.className =
            'w-32 h-32 rounded-full bg-gradient-to-br from-gray-200 to-gray-300 dark:from-gray-700 dark:to-gray-800 flex items-center justify-center border-4 border-gray-300 dark:border-gray-600 transition-all duration-300 group-hover:border-blue-400 group-hover:shadow-lg';
        newPlaceholder.innerHTML = '<i class="fas fa-user text-3xl text-gray-400 dark:text-gray-500"></i>';

        // Substituir o placeholder atual
        photoPlaceholder.parentNode.replaceChild(newPlaceholder, photoPlaceholder);

        // Remover botão de excluir
        if (removeBtn) {
            removeBtn.remove();
        }

        // Adicionar overlay de hover
        const hoverOverlay = document.createElement('div');
        hoverOverlay.className =
            'absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 rounded-full transition-all duration-300 flex items-center justify-center';
        hoverOverlay.innerHTML = `
        <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 text-center">
            <i class="fas fa-camera text-white text-xl mb-1"></i>
            <p class="text-white text-xs font-medium">Adicionar foto</p>
        </div>
    `;

        profileContainer.appendChild(hoverOverlay);

        // Adicionar campo hidden para indicar remoção
        let removeField = document.getElementById('remove_photo_field');
        if (!removeField) {
            removeField = document.createElement('input');
            removeField.type = 'hidden';
            removeField.name = 'remove_photo';
            removeField.id = 'remove_photo_field';
            removeField.value = '1';
            document.querySelector('form').appendChild(removeField);
        }

        showNotification('🗑️ Foto marcada para remoção. Clique em "Salvar Perfil" para confirmar.', 'warning');
    }

    // Cancelar seleção de foto
    function cancelPhotoSelection() {
        const hiddenInput = document.getElementById('hidden-photo-input');
        const previewDiv = document.getElementById('photo-preview');

        hiddenInput.value = '';
        previewDiv.classList.add('hidden');
        showNotification('📷 Seleção de foto cancelada', 'info');
    }

    // Mostrar notificações
    function showNotification(message, type = 'info') {
        // Remover notificação existente
        const existing = document.getElementById('temp-notification');
        if (existing) existing.remove();

        // Criar nova notificação
        const notification = document.createElement('div');
        notification.id = 'temp-notification';
        notification.className =
            `fixed top-4 right-4 z-50 max-w-sm p-4 rounded-lg shadow-lg transform transition-all duration-300 translate-x-full opacity-0`;

        // Cores baseadas no tipo
        switch (type) {
            case 'success':
                notification.className +=
                    ' bg-green-100 border border-green-400 text-green-700 dark:bg-green-900/20 dark:border-green-500 dark:text-green-400';
                break;
            case 'error':
                notification.className +=
                    ' bg-red-100 border border-red-400 text-red-700 dark:bg-red-900/20 dark:border-red-500 dark:text-red-400';
                break;
            case 'warning':
                notification.className +=
                    ' bg-yellow-100 border border-yellow-400 text-yellow-700 dark:bg-yellow-900/20 dark:border-yellow-500 dark:text-yellow-400';
                break;
            default:
                notification.className +=
                    ' bg-blue-100 border border-blue-400 text-blue-700 dark:bg-blue-900/20 dark:border-blue-500 dark:text-blue-400';
        }

        notification.innerHTML = `
        <div class="flex items-start">
            <div class="flex-1 text-sm font-medium">
                ${message}
            </div>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-current opacity-70 hover:opacity-100">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;

        document.body.appendChild(notification);

        // Animação de entrada
        setTimeout(() => {
            notification.classList.remove('translate-x-full', 'opacity-0');
        }, 100);

        // Auto-remover após 5 segundos
        setTimeout(() => {
            if (notification.parentNode) {
                notification.classList.add('translate-x-full', 'opacity-0');
                setTimeout(() => notification.remove(), 300);
            }
        }, 5000);
    }

    // Inicializar componente quando a página carregar
    document.addEventListener('DOMContentLoaded', function() {
        console.log('📸 Sistema interativo de foto de perfil carregado!');
    });

    // Interceptar submit do formulário para validar
    const profileForm = document.querySelector('form[action*="/settings/profile"]');
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            const hiddenInput = document.getElementById('hidden-photo-input');
            const removeField = document.getElementById('remove_photo_field');

            if (hiddenInput && hiddenInput.files.length > 0) {
                showNotification('📤 Enviando nova foto de perfil...', 'info');
            } else if (removeField) {
                showNotification('🗑️ Removendo foto de perfil...', 'warning');
            }
        });
    }
</script>