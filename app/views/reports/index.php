<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100 mb-8">Relatórios</h1>

        <!-- Cards de relatórios disponíveis -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Relatório de Clientes -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-2xl text-blue-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Relatório de Clientes</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Lista completa dos clientes</p>
                    </div>
                </div>
                <div class="space-y-3">
                    <a href="<?= Router::url('/reports/clients/pdf') ?>"
                        class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors">
                        <i class="fas fa-file-pdf mr-2"></i> Gerar PDF
                    </a>
                    <a href="<?= Router::url('/reports/clients/excel') ?>"
                        class="block w-full text-center bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors">
                        <i class="fas fa-file-excel mr-2"></i> Exportar Excel
                    </a>
                </div>
            </div>

            <!-- Relatório de Avaliações -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                            <i class="fas fa-clipboard-list text-2xl text-green-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Relatório de Avaliações</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Histórico de avaliações físicas</p>
                    </div>
                </div>
                <div class="space-y-3">
                    <a href="<?= Router::url('/reports/evaluations/pdf') ?>"
                        class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors">
                        <i class="fas fa-file-pdf mr-2"></i> Gerar PDF
                    </a>
                    <a href="<?= Router::url('/reports/evaluations/excel') ?>"
                        class="block w-full text-center bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors">
                        <i class="fas fa-file-excel mr-2"></i> Exportar Excel
                    </a>
                </div>
            </div>

            <!-- Relatório de Agendamentos -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar text-2xl text-purple-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Relatório de Agendamentos</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Histórico de agendamentos</p>
                    </div>
                </div>
                <div class="space-y-3">
                    <a href="<?= Router::url('/reports/appointments/pdf') ?>"
                        class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors">
                        <i class="fas fa-file-pdf mr-2"></i> Gerar PDF
                    </a>
                    <a href="<?= Router::url('/reports/appointments/excel') ?>"
                        class="block w-full text-center bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors">
                        <i class="fas fa-file-excel mr-2"></i> Exportar Excel
                    </a>
                </div>
            </div>

            <!-- Estatísticas Gerais -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900/30 rounded-lg flex items-center justify-center">
                            <i class="fas fa-chart-bar text-2xl text-yellow-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Estatísticas Gerais</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Resumo geral do sistema</p>
                    </div>
                </div>
                <div class="space-y-3">
                    <a href="<?= Router::url('/reports/statistics/pdf') ?>"
                        class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors">
                        <i class="fas fa-file-pdf mr-2"></i> Gerar PDF
                    </a>
                    <button onclick="viewStatistics()"
                        class="block w-full text-center bg-gray-600 hover:bg-gray-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors">
                        <i class="fas fa-eye mr-2"></i> Visualizar
                    </button>
                </div>
            </div>

            <!-- Relatório Personalizado -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-red-100 dark:bg-red-900/30 rounded-lg flex items-center justify-center">
                            <i class="fas fa-filter text-2xl text-red-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Relatório Personalizado</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Configure filtros personalizados</p>
                    </div>
                </div>
                <div class="space-y-3">
                    <button onclick="openCustomReport()"
                        class="block w-full text-center bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors">
                        <i class="fas fa-cog mr-2"></i> Configurar
                    </button>
                </div>
            </div>

            <!-- Backup de Dados -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center">
                            <i class="fas fa-download text-2xl text-indigo-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Backup de Dados</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Exportar todos os dados</p>
                    </div>
                </div>
                <div class="space-y-3">
                    <a href="<?= Router::url('/reports/backup/complete') ?>"
                        class="block w-full text-center bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors">
                        <i class="fas fa-database mr-2"></i> Backup Completo
                    </a>
                </div>
            </div>
        </div>

        <!-- Estatísticas Rápidas -->
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6">Estatísticas Rápidas</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 text-center">
                    <div class="text-3xl font-bold text-blue-600 mb-2"><?= $stats['total_clients'] ?? 0 ?></div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">Total de Clientes</div>
                </div>
                
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 text-center">
                    <div class="text-3xl font-bold text-green-600 mb-2"><?= $stats['total_evaluations'] ?? 0 ?></div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">Avaliações Realizadas</div>
                </div>
                
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 text-center">
                    <div class="text-3xl font-bold text-purple-600 mb-2"><?= $stats['total_appointments'] ?? 0 ?></div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">Agendamentos</div>
                </div>
                
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 text-center">
                    <div class="text-3xl font-bold text-yellow-600 mb-2"><?= $stats['this_month_evaluations'] ?? 0 ?></div>
                    <div class="text-sm text-gray-600 dark:text-gray-400">Avaliações Este Mês</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Relatório Personalizado -->
<div id="customReportModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Configurar Relatório Personalizado</h3>
            
            <form method="POST" action="<?= Router::url('/reports/custom') ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                
                <div class="space-y-4">
                    <div>
                        <label for="report_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Tipo de Relatório
                        </label>
                        <select id="report_type" name="report_type" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Selecione</option>
                            <option value="clients">Clientes</option>
                            <option value="evaluations">Avaliações</option>
                            <option value="appointments">Agendamentos</option>
                        </select>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="date_from" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Data Inicial
                            </label>
                            <input type="date" id="date_from" name="date_from"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        
                        <div>
                            <label for="date_to" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Data Final
                            </label>
                            <input type="date" id="date_to" name="date_to"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                    </div>
                    
                    <div>
                        <label for="format" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Formato
                        </label>
                        <select id="format" name="format" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:border-blue-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="pdf">PDF</option>
                            <option value="excel">Excel</option>
                        </select>
                    </div>
                </div>
                
                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" onclick="closeCustomReport()"
                        class="px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-md shadow-sm hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300">
                        Cancelar
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white text-base font-medium rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        Gerar Relatório
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openCustomReport() {
    document.getElementById('customReportModal').classList.remove('hidden');
}

function closeCustomReport() {
    document.getElementById('customReportModal').classList.add('hidden');
}

function viewStatistics() {
    // Redirecionar para página de estatísticas detalhadas
    window.location.href = "<?= Router::url('/reports/statistics') ?>";
}

// Fechar modal ao clicar fora dele
document.getElementById('customReportModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeCustomReport();
    }
});
</script>