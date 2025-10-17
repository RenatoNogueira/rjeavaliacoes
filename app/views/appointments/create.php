<div class="container mx-auto px-4 py-8">
    <div class="flex items-center space-x-4 mb-6">
        <a href="<?= Router::url('/appointments') ?>" 
           class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
            <i class="fas fa-arrow-left text-lg"></i>
        </a>
        <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Novo Agendamento</h1>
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
                            <option value="<?= $client->id ?>" <?= $client->id == $selected_client_id ? 'selected' : '' ?>>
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
                            <option value="Avaliação Física">Avaliação Física</option>
                            <option value="Consulta Nutricional">Consulta Nutricional</option>
                            <option value="Acompanhamento">Acompanhamento</option>
                            <option value="Retorno">Retorno</option>
                            <option value="Orientação de Treino">Orientação de Treino</option>
                            <option value="Outro">Outro</option>
                        </select>
                    </div>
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
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                </div>
            </div>

            <!-- Botões de Ação -->
            <div class="flex justify-end space-x-4">
                <a href="<?= Router::url('/appointments') ?>"
                   class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700 transition-colors duration-200">
                    Cancelar
                </a>
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200"
                        <?= empty($clients) ? 'disabled' : '' ?>>
                    <i class="fas fa-save mr-2"></i>
                    Criar Agendamento
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set default date/time to next hour
    const now = new Date();
    now.setHours(now.getHours() + 1);
    now.setMinutes(0);
    
    const defaultDateTime = now.toISOString().slice(0, 16);
    document.getElementById('data_agendamento').value = defaultDateTime;
    
    // Validate appointment time
    const dataAgendamentoInput = document.getElementById('data_agendamento');
    dataAgendamentoInput.addEventListener('change', function() {
        const selectedDate = new Date(this.value);
        const now = new Date();
        
        if (selectedDate <= now) {
            alert('Por favor, selecione uma data e hora futura.');
            this.value = '';
            return;
        }
        
        // Check if it's a reasonable time (between 6 AM and 10 PM)
        const hour = selectedDate.getHours();
        if (hour < 6 || hour > 22) {
            const confirm = window.confirm('Você selecionou um horário fora do expediente normal (6h às 22h). Deseja continuar?');
            if (!confirm) {
                this.value = '';
            }
        }
    });
    
    // Auto-select client if coming from client page
    const urlParams = new URLSearchParams(window.location.search);
    const clientId = urlParams.get('client_id');
    if (clientId) {
        document.getElementById('cliente_id').value = clientId;
    }
});
</script>