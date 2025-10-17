<?php $title = 'Dashboard de Relatórios'; ?>
<?php include_once '../app/views/layouts/header.php'; ?>

<div class="flex-1 space-y-6">
    <!-- Page Header -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    <i class="fas fa-chart-line mr-2 text-blue-600"></i>
                    Dashboard de Relatórios
                </h1>
                <p class="mt-2 text-gray-600">Visão geral das estatísticas do sistema</p>
            </div>
            <div class="flex space-x-3">
                <a href="<?= Router::url('/reports') ?>" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Voltar aos Relatórios
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Clients -->
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow p-6 text-white">
            <div class="flex items-center">
                <div class="flex-1">
                    <p class="text-blue-100 text-sm">Total de Clientes</p>
                    <p class="text-3xl font-bold"><?= $stats['total_clients'] ?? 0 ?></p>
                </div>
                <div class="w-12 h-12 bg-blue-400 bg-opacity-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-blue-100 text-sm">
                <span class="font-medium text-green-200">+<?= $stats['new_clients_this_month'] ?? 0 ?></span>
                <span class="ml-2">novos este mês</span>
            </div>
        </div>

        <!-- Total Appointments -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow p-6 text-white">
            <div class="flex items-center">
                <div class="flex-1">
                    <p class="text-green-100 text-sm">Total de Agendamentos</p>
                    <p class="text-3xl font-bold"><?= $stats['total_appointments'] ?? 0 ?></p>
                </div>
                <div class="w-12 h-12 bg-green-400 bg-opacity-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-green-100 text-sm">
                <span class="font-medium text-green-200"><?= $stats['appointments_today'] ?? 0 ?></span>
                <span class="ml-2">hoje</span>
            </div>
        </div>

        <!-- Appointments This Month -->
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg shadow p-6 text-white">
            <div class="flex items-center">
                <div class="flex-1">
                    <p class="text-purple-100 text-sm">Agend. Este Mês</p>
                    <p class="text-3xl font-bold"><?= $stats['appointments_this_month'] ?? 0 ?></p>
                </div>
                <div class="w-12 h-12 bg-purple-400 bg-opacity-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-purple-100 text-sm">
                <span class="font-medium text-purple-200"><?= $stats['appointments_this_week'] ?? 0 ?></span>
                <span class="ml-2">esta semana</span>
            </div>
        </div>

        <!-- Total Evaluations -->
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg shadow p-6 text-white">
            <div class="flex items-center">
                <div class="flex-1">
                    <p class="text-orange-100 text-sm">Total de Avaliações</p>
                    <p class="text-3xl font-bold"><?= $stats['total_evaluations'] ?? 0 ?></p>
                </div>
                <div class="w-12 h-12 bg-orange-400 bg-opacity-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clipboard-check text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-orange-100 text-sm">
                <span class="font-medium text-orange-200"><?= $stats['evaluations_this_month'] ?? 0 ?></span>
                <span class="ml-2">este mês</span>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Appointments Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-chart-line mr-2 text-blue-600"></i>
                Agendamentos por Mês
            </h3>
            <div class="h-64" id="appointmentsChart">
                <canvas id="appointmentsCanvas"></canvas>
            </div>
        </div>

        <!-- Clients Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-chart-bar mr-2 text-green-600"></i>
                Novos Clientes por Mês
            </h3>
            <div class="h-64" id="clientsChart">
                <canvas id="clientsCanvas"></canvas>
            </div>
        </div>
    </div>

    <!-- Evaluations Types Chart -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            <i class="fas fa-chart-pie mr-2 text-purple-600"></i>
            Tipos de Avaliações
        </h3>
        <div class="h-64" id="evaluationsChart">
            <canvas id="evaluationsCanvas"></canvas>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Ações Rápidas</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <a href="<?= Router::url('/reports/clients') ?>" class="border border-gray-200 rounded-lg p-4 text-center hover:bg-gray-50 transition-colors">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-users"></i>
                </div>
                <h4 class="font-medium text-gray-900">Relatório de Clientes</h4>
                <p class="text-sm text-gray-500 mt-1">Visualizar dados dos clientes</p>
            </a>

            <a href="<?= Router::url('/reports/appointments') ?>" class="border border-gray-200 rounded-lg p-4 text-center hover:bg-gray-50 transition-colors">
                <div class="w-12 h-12 bg-green-100 text-green-600 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h4 class="font-medium text-gray-900">Relatório de Agendamentos</h4>
                <p class="text-sm text-gray-500 mt-1">Análise de agendamentos</p>
            </a>

            <a href="<?= Router::url('/reports/evaluations') ?>" class="border border-gray-200 rounded-lg p-4 text-center hover:bg-gray-50 transition-colors">
                <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-clipboard-check"></i>
                </div>
                <h4 class="font-medium text-gray-900">Relatório de Avaliações</h4>
                <p class="text-sm text-gray-500 mt-1">Dados das avaliações físicas</p>
            </a>
        </div>
    </div>
</div>

<!-- Charts Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const chartData = <?= json_encode($chartData ?? []) ?>;
    
    // Appointments Chart
    if (chartData.appointments_by_month) {
        const appointmentsCtx = document.getElementById('appointmentsCanvas').getContext('2d');
        new Chart(appointmentsCtx, {
            type: 'line',
            data: {
                labels: chartData.appointments_by_month.labels || [],
                datasets: [{
                    label: 'Agendamentos',
                    data: chartData.appointments_by_month.data || [],
                    borderColor: '#3B82F6',
                    backgroundColor: '#3B82F6',
                    tension: 0.1,
                    fill: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
    
    // Clients Chart
    if (chartData.clients_by_month) {
        const clientsCtx = document.getElementById('clientsCanvas').getContext('2d');
        new Chart(clientsCtx, {
            type: 'bar',
            data: {
                labels: chartData.clients_by_month.labels || [],
                datasets: [{
                    label: 'Novos Clientes',
                    data: chartData.clients_by_month.data || [],
                    backgroundColor: '#10B981'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
    
    // Evaluations Chart
    if (chartData.evaluations_by_type) {
        const evaluationsCtx = document.getElementById('evaluationsCanvas').getContext('2d');
        new Chart(evaluationsCtx, {
            type: 'pie',
            data: {
                labels: chartData.evaluations_by_type.labels || [],
                datasets: [{
                    data: chartData.evaluations_by_type.data || [],
                    backgroundColor: ['#8B5CF6', '#F59E0B', '#EF4444', '#06B6D4', '#84CC16']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
});
</script>

<?php include_once '../app/views/layouts/footer.php'; ?>