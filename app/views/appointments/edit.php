<div class="container mx-auto px-4 py-8">
    <div class="flex items-center space-x-4 mb-6">
        <a href="<?= Router::url('/appointments/' . $appointment->id) ?>" 
           class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
            <i class="fas fa-arrow-left text-lg"></i>
        </a>
        <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Editar Agendamento</h1>
    </div>

    <div class="max-w-2xl mx-auto">
        <form method="POST" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
            
            <!-- Informações Básicas -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                    Informações do Agendamento
                </h2>
                
                <div class="space-y-6">
                    <div>
                        <label for="cliente_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Cliente <span class="text-red-500">*</span>
                        </label>
                        <select id="cliente_id" name="cliente_id" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Selecione um cliente</option>
                            <?php foreach ($clients as $client): ?>
                            <option value="<?= $client->id ?>" <?= $client->id == $appointment->cliente_id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($client->nome) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (empty($clients)): ?>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            <i class="fas fa-info-circle mr-1"></i>
                            Nenhum cliente cadastrado. 
                            <a href="<?= Router::url('/clients/create') ?>" class="text-blue-600 hover:text-blue-800 dark:text-blue-400">Cadastre um cliente primeiro</a>.
                        </p>
                        <?php endif; ?>
                    </div>
                    
                    <div>
                        <label for="data_agendamento" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Data e Hora <span class="text-red-500">*</span>
                        </label>
                        <input type="datetime-local" id="data_agendamento" name="data_agendamento" 
                               value="<?= date('Y-m-d\TH:i', strtotime($appointment->data_agendamento)) ?>"
                               min="<?= date('Y-m-d\TH:i') ?>" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Selecione uma data e hora futura para o agendamento
                        </p>
                    </div>
                    
                    <div>
                        <label for="tipo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Tipo de Serviço <span class="text-red-500">*</span>
                        </label>
                        <select id="tipo" name="tipo" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Selecione o tipo de serviço</option>
                            <option value="Avaliação Física" <?= $appointment->tipo === 'Avaliação Física' ? 'selected' : '' ?>>Avaliação Física</option>
                            <option value="Consulta Nutricional" <?= $appointment->tipo === 'Consulta Nutricional' ? 'selected' : '' ?>>Consulta Nutricional</option>
                            <option value="Acompanhamento" <?= $appointment->tipo === 'Acompanhamento' ? 'selected' : '' ?>>Acompanhamento</option>
                            <option value="Retorno" <?= $appointment->tipo === 'Retorno' ? 'selected' : '' ?>>Retorno</option>
                            <option value="Orientação de Treino" <?= $appointment->tipo === 'Orientação de Treino' ? 'selected' : '' ?>>Orientação de Treino</option>
                            <option value="Outro" <?= $appointment->tipo === 'Outro' ? 'selected' : '' ?>>Outro</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Status -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                    Status Atual
                </h2>
                
                <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <?php
                    $statusConfig = [
                        'agendado' => ['color' => 'yellow', 'icon' => 'fa-clock', 'label' => 'Agendado'],
                        'confirmado' => ['color' => 'green', 'icon' => 'fa-check-circle', 'label' => 'Confirmado'],
                        'realizado' => ['color' => 'purple', 'icon' => 'fa-clipboard-check', 'label' => 'Realizado'],
                        'cancelado' => ['color' => 'red', 'icon' => 'fa-times-circle', 'label' => 'Cancelado']
                    ];
                    
                    $config = $statusConfig[$appointment->status] ?? ['color' => 'gray', 'icon' => 'fa-question', 'label' => ucfirst($appointment->status)];
                    ?>
                    
                    <div class="flex items-center">
                        <i class="fas <?= $config['icon'] ?> text-<?= $config['color'] ?>-600 dark:text-<?= $config['color'] ?>-400 text-lg mr-3"></i>
                        <span class="text-<?= $config['color'] ?>-800 dark:text-<?= $config['color'] ?>-300 font-medium">
                            Status: <?= $config['label'] ?>
                        </span>
                    </div>
                    
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        O status do agendamento não pode ser alterado diretamente através da edição. Use as ações específicas na página de detalhes.
                    </p>
                </div>
            </div>

            <!-- Observações -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-sticky-note mr-2 text-blue-600"></i>
                    Observações
                </h2>
                
                <div>
                    <label for="observacoes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Anotações adicionais (opcional)
                    </label>
                    <textarea id="observacoes" name="observacoes" rows="4"
                              placeholder="Digite observações importantes sobre o agendamento..."
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"><?= htmlspecialchars($appointment->observacoes ?? '') ?></textarea>
                </div>
            </div>

            <!-- Botões de Ação -->
            <div class="flex justify-between items-center pt-6 border-t border-gray-200 dark:border-gray-700">
                <div>
                    <button type="button" onclick="confirmDelete()" 
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                        <i class="fas fa-trash mr-2"></i> Excluir Agendamento
                    </button>
                </div>
                
                <div class="flex space-x-4">
                    <a href="<?= Router::url('/appointments/' . $appointment->id) ?>"
                       class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700 transition-colors duration-200">
                        Cancelar
                    </a>
                    <button type="submit"
                            class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200"
                            <?= empty($clients) ? 'disabled' : '' ?>>
                        <i class="fas fa-save mr-2"></i>
                        Salvar Alterações
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validate appointment time
    const dataAgendamentoInput = document.getElementById('data_agendamento');
    dataAgendamentoInput.addEventListener('change', function() {
        const selectedDate = new Date(this.value);
        const now = new Date();
        
        if (selectedDate <= now) {
            alert('Por favor, selecione uma data e hora futura.');
            this.value = '<?= date('Y-m-d\TH:i', strtotime($appointment->data_agendamento)) ?>';
            return;
        }
        
        // Check if it's a reasonable time (between 6 AM and 10 PM)
        const hour = selectedDate.getHours();
        if (hour < 6 || hour > 22) {
            const confirm = window.confirm('Você selecionou um horário fora do expediente normal (6h às 22h). Deseja continuar?');
            if (!confirm) {
                this.value = '<?= date('Y-m-d\TH:i', strtotime($appointment->data_agendamento)) ?>';
            }
        }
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
});
</script>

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
                    Tem certeza que deseja excluir este agendamento? Esta ação não pode ser desfeita e o agendamento será removido permanentemente.
                </p>
            </div>
            <div class="items-center px-4 py-3">
                <button onclick="closeDeleteModal()" 
                    class="px-4 py-2 bg-gray-200 text-gray-800 text-base font-medium rounded-md shadow-sm hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 mr-2">
                    Cancelar
                </button>
                <form method="POST" action="<?= Router::url('/appointments/' . $appointment->id . '/delete') ?>" class="inline">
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
