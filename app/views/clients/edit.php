<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center mb-6">
            <a href="<?= Router::url('/clients/' . $client->id) ?>"
                class="text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200 mr-4">
                <i class="fas fa-arrow-left mr-2"></i> Voltar
            </a>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">
                Editar Cliente: <?= htmlspecialchars($client->nome) ?>
            </h1>
        </div>

        <?php if (isset($error)): ?>
            <div
                class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 dark:bg-red-900/20 dark:border-red-500 dark:text-red-400">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
            <form method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">

                <!-- Foto atual -->
                <?php if (!empty($client->foto)): ?>
                    <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                            <i class="fas fa-image mr-2 text-blue-600"></i> Foto Atual
                        </h3>
                        <div class="flex items-center space-x-4">
                            <img src="./public/uploads/<?= $client->foto ?>" alt="Foto atual"
                                class="w-full h-32 object-cover rounded-lg">
                            class="w-20 h-20 rounded-full object-cover border-2 border-gray-200 dark:border-gray-600">
                            <div class="text-sm text-gray-600 dark:text-gray-400">
                                <p>Foto atual do cliente</p>
                                <label class="flex items-center mt-2">
                                    <input type="checkbox" name="remove_photo" value="1"
                                        class="rounded border-gray-300 text-red-600 shadow-sm focus:border-red-300 focus:ring focus:ring-red-200 focus:ring-opacity-50">
                                    <span class="ml-2 text-red-600">Remover foto atual</span>
                                </label>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Dados Pessoais -->
                <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="fas fa-user mr-2 text-blue-600"></i> Dados Pessoais
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="nome" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Nome Completo *
                            </label>
                            <input type="text" id="nome" name="nome" required
                                value="<?= htmlspecialchars($client->nome) ?>"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                placeholder="Nome completo do cliente">
                        </div>

                        <div>
                            <label for="data_nascimento"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Data de Nascimento
                            </label>
                            <input type="date" id="data_nascimento" name="data_nascimento"
                                value="<?= htmlspecialchars($client->data_nascimento ?? '') ?>"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>

                        <div>
                            <label for="sexo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Sexo
                            </label>
                            <select id="sexo" name="sexo"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="">Selecione</option>
                                <option value="masculino" <?= $client->sexo === 'masculino' ? 'selected' : '' ?>>
                                    Masculino</option>
                                <option value="feminino" <?= $client->sexo === 'feminino' ? 'selected' : '' ?>>Feminino
                                </option>
                                <option value="outro" <?= $client->sexo === 'outro' ? 'selected' : '' ?>>Outro</option>
                            </select>
                        </div>

                        <div>
                            <label for="foto" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                <?= !empty($client->foto) ? 'Nova Foto do Cliente' : 'Foto do Cliente' ?>
                            </label>
                            <input type="file" id="foto" name="foto" accept="image/*"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                Formatos aceitos: JPG, PNG, GIF (máx. 5MB)
                                <?= !empty($client->foto) ? ' • Deixe vazio para manter a foto atual' : '' ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Contato -->
                <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="fas fa-envelope mr-2 text-green-600"></i> Informações de Contato
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Email
                            </label>
                            <input type="email" id="email" name="email"
                                value="<?= htmlspecialchars($client->email ?? '') ?>"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                placeholder="email@exemplo.com">
                        </div>

                        <div>
                            <label for="telefone"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Telefone
                            </label>
                            <input type="tel" id="telefone" name="telefone"
                                value="<?= htmlspecialchars($client->telefone ?? '') ?>"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                placeholder="(00) 00000-0000">
                        </div>
                    </div>
                </div>

                <!-- Endereço -->
                <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="fas fa-map-marker-alt mr-2 text-red-600"></i> Endereço
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="md:col-span-2">
                            <label for="endereco"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Endereço
                            </label>
                            <input type="text" id="endereco" name="endereco"
                                value="<?= htmlspecialchars($client->endereco ?? '') ?>"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                placeholder="Rua, Avenida, etc.">
                        </div>

                        <div>
                            <label for="cidade" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Cidade
                            </label>
                            <input type="text" id="cidade" name="cidade"
                                value="<?= htmlspecialchars($client->cidade ?? '') ?>"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                placeholder="Nome da cidade">
                        </div>

                        <div>
                            <label for="cep" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                CEP
                            </label>
                            <input type="text" id="cep" name="cep" value="<?= htmlspecialchars($client->cep ?? '') ?>"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                placeholder="00000-000">
                        </div>
                    </div>
                </div>

                <!-- Dados Profissionais -->
                <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="fas fa-briefcase mr-2 text-yellow-600"></i> Dados Profissionais
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="profissao" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Profissão
                            </label>
                            <input type="text" id="profissao" name="profissao"
                                value="<?= htmlspecialchars($client->profissao ?? '') ?>"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                placeholder="Profissão do cliente">
                        </div>

                        <div>
                            <label for="estado_civil" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Estado Civil
                            </label>
                            <select id="estado_civil" name="estado_civil"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="">Selecione</option>
                                <option value="solteiro" <?= ($client->estado_civil ?? '') === 'solteiro' ? 'selected' : '' ?>>Solteiro(a)</option>
                                <option value="casado" <?= ($client->estado_civil ?? '') === 'casado' ? 'selected' : '' ?>>Casado(a)</option>
                                <option value="divorciado" <?= ($client->estado_civil ?? '') === 'divorciado' ? 'selected' : '' ?>>Divorciado(a)</option>
                                <option value="viuvo" <?= ($client->estado_civil ?? '') === 'viuvo' ? 'selected' : '' ?>>Viúvo(a)</option>
                                <option value="uniao_estavel" <?= ($client->estado_civil ?? '') === 'uniao_estavel' ? 'selected' : '' ?>>União Estável</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Dados Físicos e Objetivos -->
                <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="fas fa-dumbbell mr-2 text-orange-600"></i> Dados Físicos e Objetivos
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="altura" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Altura (metros)
                            </label>
                            <input type="number" id="altura" name="altura" step="0.01" min="0" max="3"
                                value="<?= htmlspecialchars($client->altura ?? '') ?>"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                placeholder="Ex: 1.75">
                        </div>

                        <div>
                            <label for="peso_inicial" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Peso Inicial (kg)
                            </label>
                            <input type="number" id="peso_inicial" name="peso_inicial" step="0.1" min="0" max="500"
                                value="<?= htmlspecialchars($client->peso_inicial ?? '') ?>"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                placeholder="Ex: 75.5">
                        </div>
                    </div>

                    <div>
                        <label for="objetivo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Objetivo
                        </label>
                        <textarea id="objetivo" name="objetivo" rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                            placeholder="Descreva os objetivos do cliente (emagrecimento, ganho de massa, condicionamento, etc.)"><?= htmlspecialchars($client->objetivo ?? '') ?></textarea>
                    </div>
                </div>

                <!-- Observações e Informações Médicas -->
                <div class="pb-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        <i class="fas fa-heartbeat mr-2 text-purple-600"></i> Observações e Informações Médicas
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label for="observacoes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Observações Gerais
                            </label>
                            <textarea id="observacoes" name="observacoes" rows="3"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                placeholder="Observações gerais sobre o cliente..."><?= htmlspecialchars($client->observacoes ?? '') ?></textarea>
                        </div>

                        <div>
                            <label for="observacoes_medicas"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Observações Médicas
                            </label>
                            <textarea id="observacoes_medicas" name="observacoes_medicas" rows="4"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                placeholder="Informações relevantes sobre saúde, lesões, medicamentos, etc."><?= htmlspecialchars($client->observacoes_medicas ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Botões -->
                <div class="flex justify-between items-center pt-6 border-t border-gray-200 dark:border-gray-700">
                    <div>
                        <button type="button" onclick="confirmDelete()"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                            <i class="fas fa-trash mr-2"></i> Excluir Cliente
                        </button>
                    </div>

                    <div class="flex space-x-4">
                        <a href="<?= Router::url('/clients/' . $client->id) ?>"
                            class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded-lg font-medium transition-colors duration-200 dark:bg-gray-600 dark:hover:bg-gray-500 dark:text-white">
                            Cancelar
                        </a>
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors duration-200">
                            <i class="fas fa-save mr-2"></i> Salvar Alterações
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal de confirmação de exclusão -->
<div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 dark:bg-red-900">
                <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 text-xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mt-4">Confirmar Exclusão</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Tem certeza que deseja excluir este cliente? Esta ação não pode ser desfeita e todos os dados
                    relacionados serão perdidos.
                </p>
            </div>
            <div class="items-center px-4 py-3">
                <button onclick="closeDeleteModal()"
                    class="px-4 py-2 bg-gray-200 text-gray-800 text-base font-medium rounded-md shadow-sm hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 mr-2">
                    Cancelar
                </button>
                <form method="POST" action="<?= Router::url('/clients/' . $client->id . '/delete') ?>" class="inline">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                    <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                        Excluir
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Máscara para telefone
    document.getElementById('telefone').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length <= 11) {
            value = value.replace(/(\d{2})(\d)/, '($1) $2');
            value = value.replace(/(\d{4,5})(\d{4})$/, '$1-$2');
        }
        e.target.value = value;
    });

    // Máscara para CEP
    document.getElementById('cep').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length <= 8) {
            value = value.replace(/(\d{5})(\d)/, '$1-$2');
        }
        e.target.value = value;
    });

    // Modal de exclusão
    function confirmDelete() {
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }

    // Fechar modal ao clicar fora dele
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });
</script>