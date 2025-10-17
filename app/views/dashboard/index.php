<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Dashboard</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400"><?= ucfirst($currentDate); ?></p>
    </div>

    <!-- Cards de Estatísticas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Card Clientes -->
        <div class="card stat-card bg-white p-6 dark:bg-gray-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Clientes Cadastrados</p>
                    <h2 class="text-3xl font-bold dark:text-white mt-2"><?= $totalClients ?></h2>
                    <div class="flex items-center mt-3">
                        <span class="text-green-500 text-sm font-medium flex items-center">
                            <i class="fas fa-arrow-up mr-1 text-xs"></i> 5.2%
                        </span>
                        <span class="text-gray-400 text-sm ml-2">desde o mês passado</span>
                    </div>
                </div>
                <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-full">
                    <i class="fas fa-users text-blue-500 dark:text-blue-300 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Card Avaliações -->
        <div class="card stat-card bg-white p-6 dark:bg-gray-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Avaliações Realizadas</p>
                    <h2 class="text-3xl font-bold dark:text-white mt-2"><?= $totalEvaluations ?></h2>
                    <div class="flex items-center mt-3">
                        <span class="text-green-500 text-sm font-medium flex items-center">
                            <i class="fas fa-arrow-up mr-1 text-xs"></i> 12.7%
                        </span>
                        <span class="text-gray-400 text-sm ml-2">desde o mês passado</span>
                    </div>
                </div>
                <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-full">
                    <i class="fas fa-clipboard-check text-green-500 dark:text-green-300 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Card Agendamentos -->
        <div class="card stat-card bg-white p-6 dark:bg-gray-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Agendamentos Pendentes</p>
                    <h2 class="text-3xl font-bold dark:text-white mt-2"><?= $totalAppointments ?></h2>
                    <div class="flex items-center mt-3">
                        <span class="text-red-500 text-sm font-medium flex items-center">
                            <i class="fas fa-arrow-down mr-1 text-xs"></i> 2.3%
                        </span>
                        <span class="text-gray-400 text-sm ml-2">desde o mês passado</span>
                    </div>
                </div>
                <div class="bg-amber-50 dark:bg-amber-900/20 p-4 rounded-full">
                    <i class="fas fa-calendar-alt text-amber-500 dark:text-amber-300 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Card Treinos -->
        <div class="card stat-card bg-white p-6 dark:bg-gray-800">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Treinos Ativos</p>
                    <h2 class="text-3xl font-bold dark:text-white mt-2"><?= $totalWorkouts ?></h2>
                    <div class="flex items-center mt-3">
                        <span class="text-green-500 text-sm font-medium flex items-center">
                            <i class="fas fa-arrow-up mr-1 text-xs"></i> 8.1%
                        </span>
                        <span class="text-gray-400 text-sm ml-2">desde o mês passado</span>
                    </div>
                </div>
                <div class="bg-purple-50 dark:bg-purple-900/20 p-4 rounded-full">
                    <i class="fas fa-dumbbell text-purple-500 dark:text-purple-300 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Widget de Sincronização -->
    <?php if ($syncStatus): ?>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-8">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                <i class="fas fa-sync-alt mr-2 text-blue-600"></i>Status de Sincronização
            </h3>
            <div class="flex gap-2">
                <button onclick="refreshSyncStatus()" class="text-sm px-3 py-1 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-600 dark:text-gray-300 rounded">
                    <i class="fas fa-refresh mr-1"></i>Atualizar
                </button>
                <a href="<?= Router::url('/admin/sync-tools') ?>" class="text-sm px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded">
                    <i class="fas fa-cog mr-1"></i>Gerenciar
                </a>
            </div>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <!-- SQLite Status -->
            <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                <div class="text-2xl mb-1">
                    <?php if ($syncStatus['primary_connection'] === 'connected'): ?>
                        <i class="fas fa-database text-green-600"></i>
                    <?php else: ?>
                        <i class="fas fa-database text-red-600"></i>
                    <?php endif; ?>
                </div>
                <div class="text-xs font-medium text-gray-700 dark:text-gray-300">SQLite</div>
                <div class="text-xs <?= $syncStatus['primary_connection'] === 'connected' ? 'text-green-600' : 'text-red-600' ?>">
                    <?= ucfirst($syncStatus['primary_connection']) ?>
                </div>
            </div>
            
            <!-- MySQL Status -->
            <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                <div class="text-2xl mb-1">
                    <?php if ($syncStatus['secondary_connection'] === 'connected'): ?>
                        <i class="fas fa-server text-green-600"></i>
                    <?php else: ?>
                        <i class="fas fa-server text-red-600"></i>
                    <?php endif; ?>
                </div>
                <div class="text-xs font-medium text-gray-700 dark:text-gray-300">MySQL</div>
                <div class="text-xs <?= $syncStatus['secondary_connection'] === 'connected' ? 'text-green-600' : 'text-red-600' ?>">
                    <?= ucfirst($syncStatus['secondary_connection']) ?>
                </div>
            </div>
            
            <!-- Sync Status -->
            <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                <div class="text-2xl mb-1">
                    <?php if ($syncStatus['sync_enabled']): ?>
                        <i class="fas fa-sync-alt text-blue-600"></i>
                    <?php else: ?>
                        <i class="fas fa-sync-alt text-gray-400"></i>
                    <?php endif; ?>
                </div>
                <div class="text-xs font-medium text-gray-700 dark:text-gray-300">Sincronização</div>
                <div class="text-xs <?= $syncStatus['sync_enabled'] ? 'text-blue-600' : 'text-gray-500' ?>">
                    <?= $syncStatus['sync_enabled'] ? 'Ativa' : 'Inativa' ?>
                </div>
            </div>
            
            <!-- Queue Status -->
            <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                <div class="text-2xl mb-1">
                    <?php if ($syncStatus['sync_queue_size'] > 0): ?>
                        <i class="fas fa-list text-yellow-600"></i>
                    <?php else: ?>
                        <i class="fas fa-check-circle text-green-600"></i>
                    <?php endif; ?>
                </div>
                <div class="text-xs font-medium text-gray-700 dark:text-gray-300">Queue</div>
                <div class="text-xs <?= $syncStatus['sync_queue_size'] > 0 ? 'text-yellow-600' : 'text-green-600' ?>">
                    <?= $syncStatus['sync_queue_size'] ?> itens
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <?php if ($syncStatus['sync_queue_size'] > 0): ?>
        <div class="mt-4 flex justify-center">
            <button onclick="quickSync()" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm rounded-lg">
                <i class="fas fa-bolt mr-2"></i>Sincronização Rápida (<?= $syncStatus['sync_queue_size'] ?> itens)
            </button>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Gráficos e Seções -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Gráfico de Evolução -->
        <div class="card bg-white p-6 dark:bg-gray-800">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold dark:text-white section-title">Evolução de Peso</h2>
                <div class="flex space-x-2">
                    <button class="text-xs px-3 py-1 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">6M</button>
                    <button class="text-xs px-3 py-1 rounded-full bg-blue-50 dark:bg-blue-900/30 text-blue-500 dark:text-blue-300">12M</button>
                    <button class="text-xs px-3 py-1 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">All</button>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="evolucaoPesoChart"></canvas>
            </div>
        </div>

        <!-- Gráfico de IMC -->
        <div class="card bg-white p-6 dark:bg-gray-800">
            <h2 class="text-xl font-semibold dark:text-white mb-6 section-title">Distribuição de IMC</h2>
            <div class="chart-container">
                <canvas id="imcChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Seção de Agendamentos -->
    <div class="card bg-white p-6 mb-8 dark:bg-gray-800">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold dark:text-white section-title">Próximos Agendamentos</h2>
            <a href="<?= Router::url('/appointments') ?>" class="btn btn-primary flex items-center text-sm">
                Ver todos <i class="fas fa-arrow-right ml-2 text-xs"></i>
            </a>
        </div>

        <div class="overflow-x-auto table-container">
            <table>
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Data/Hora</th>
                        <th>Tipo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($upcomingAppointments as $appointment): ?>
                    <?php $client = $appointment->client(); ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                        <td class="font-medium dark:text-white">
                            <?= htmlspecialchars($client ? $client->nome : 'Cliente não encontrado') ?>
                        </td>
                        <td class="text-gray-600 dark:text-gray-300">
                            <?= date('d/m/Y H:i', strtotime($appointment->data_agendamento)) ?>
                        </td>
                        <td class="text-gray-600 dark:text-gray-300">
                            <?= htmlspecialchars($appointment->tipo) ?>
                        </td>
                        <td>
                            <span class="status-badge <?= $appointment->getStatusBadgeClass() ?>">
                                <?= $appointment->getStatusLabel() ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($upcomingAppointments)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-gray-500 dark:text-gray-400 py-8">
                            Nenhum agendamento encontrado
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Seção de Avaliações Recentes -->
    <div class="card bg-white p-6 dark:bg-gray-800">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold dark:text-white section-title">Avaliações Recentes</h2>
            <a href="<?= Router::url('/evaluations') ?>" class="btn btn-primary flex items-center text-sm">
                Ver todas <i class="fas fa-arrow-right ml-2 text-xs"></i>
            </a>
        </div>

        <div class="overflow-x-auto table-container">
            <table>
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Data</th>
                        <th>Peso (kg)</th>
                        <th>IMC</th>
                        <th>% Gordura</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($recentEvaluations as $evaluation): ?>
                    <?php $client = $evaluation->client(); ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                        <td class="font-medium dark:text-white">
                            <?= htmlspecialchars($client ? $client->nome : 'Cliente não encontrado') ?>
                        </td>
                        <td class="text-gray-600 dark:text-gray-300">
                            <?= date('d/m/Y', strtotime($evaluation->data_avaliacao)) ?>
                        </td>
                        <td class="text-gray-600 dark:text-gray-300">
                            <?= $evaluation->peso ? number_format($evaluation->peso, 2) : '--' ?>
                        </td>
                        <td class="text-gray-600 dark:text-gray-300">
                            <?= $evaluation->imc ? number_format($evaluation->imc, 1) : '--' ?>
                        </td>
                        <td class="text-gray-600 dark:text-gray-300">
                            <?= $evaluation->percentual_gordura ? number_format($evaluation->percentual_gordura, 1) . '%' : '--' ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($recentEvaluations)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-gray-500 dark:text-gray-400 py-8">
                            Nenhuma avaliação encontrada
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Aguardar o carregamento completo do DOM
document.addEventListener('DOMContentLoaded', function() {
    // Dados reais do gráfico de evolução de peso
    const weightEvolutionData = <?= json_encode($weightEvolutionData) ?>;
    
    // Gráfico de Evolução de Peso
    const evolucaoPesoCtx = document.getElementById('evolucaoPesoChart').getContext('2d');
    const evolucaoPesoChart = new Chart(evolucaoPesoCtx, {
        type: 'line',
        data: {
            labels: weightEvolutionData.labels,
            datasets: [{
                label: 'Peso Médio (kg)',
                data: weightEvolutionData.data,
                borderColor: '#4361ee',
                backgroundColor: 'rgba(67, 97, 238, 0.05)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 20
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    grid: {
                        drawBorder: false
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Dados reais do gráfico de distribuição de IMC
    const imcDistributionData = <?= json_encode($imcDistributionData) ?>;
    
    // Gráfico de IMC
    const imcCtx = document.getElementById('imcChart').getContext('2d');
    const imcChart = new Chart(imcCtx, {
        type: 'doughnut',
        data: {
            labels: imcDistributionData.labels,
            datasets: [{
                data: imcDistributionData.data,
                backgroundColor: [
                    'rgba(67, 97, 238, 0.8)',
                    'rgba(76, 201, 240, 0.8)',
                    'rgba(247, 37, 133, 0.8)',
                    'rgba(230, 57, 70, 0.8)'
                ],
                borderColor: [
                    'rgba(67, 97, 238, 1)',
                    'rgba(76, 201, 240, 1)',
                    'rgba(247, 37, 133, 1)',
                    'rgba(230, 57, 70, 1)'
                ],
                borderWidth: 1,
                hoverOffset: 15
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        usePointStyle: true,
                        padding: 20
                    }
                }
            },
            cutout: '70%'
        }
    });
    
    // Funções para o widget de sincronização
    window.refreshSyncStatus = async function() {
        try {
            const response = await fetch('<?= Router::url('/admin/sync-status') ?>?json=1');
            const data = await response.json();
            
            if (data.success) {
                // Atualizar os status visuais
                updateSyncWidget(data.stats);
            }
        } catch (error) {
            console.error('Erro ao atualizar status de sincronização:', error);
        }
    };
    
    window.quickSync = async function() {
        if (!confirm('Executar sincronização rápida dos itens pendentes na queue?')) {
            return;
        }
        
        try {
            const response = await fetch('<?= Router::url('/admin/sync-action') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=quick_sync'
            });
            
            const data = await response.json();
            
            if (data.success) {
                showSyncAlert('success', data.message);
                refreshSyncStatus();
            } else {
                showSyncAlert('error', data.message);
            }
        } catch (error) {
            showSyncAlert('error', 'Erro de comunicação: ' + error.message);
        }
    };
    
    function showSyncAlert(type, message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `fixed top-4 right-4 p-4 rounded-lg z-50 ${type === 'success' ? 'bg-green-100 border border-green-300 text-green-700' : 'bg-red-100 border border-red-300 text-red-700'}`;
        alertDiv.innerHTML = `
            <div class="flex items-center">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-2"></i>
                <span>${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-lg">&times;</button>
            </div>
        `;
        
        document.body.appendChild(alertDiv);
        
        setTimeout(() => {
            if (alertDiv.parentElement) {
                alertDiv.remove();
            }
        }, 5000);
    }
});</script>
