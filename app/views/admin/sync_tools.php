<div class="container mx-auto px-4 py-8 max-w-6xl">
    <!-- Header -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">
                    <i class="fas fa-sync-alt mr-2 text-blue-600"></i>
                    Sincronização de Bancos de Dados
                </h1>
                <p class="text-gray-600 dark:text-gray-400 mt-2">Gerenciamento da sincronização SQLite ↔ MySQL</p>
            </div>
            <div class="flex gap-2">
                <button onclick="refreshStatus()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-refresh mr-2"></i>Atualizar
                </button>
                <a href="<?= Router::url('/dashboard') ?>" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-home mr-2"></i>Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Navegação -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4 mb-6">
        <nav class="flex space-x-4 overflow-x-auto">
            <a href="?action=dashboard" 
               class="px-4 py-2 rounded-lg whitespace-nowrap <?= $action === 'dashboard' ? 'bg-blue-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' ?>">
                <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
            </a>
            <a href="?action=status" 
               class="px-4 py-2 rounded-lg whitespace-nowrap <?= $action === 'status' ? 'bg-blue-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' ?>">
                <i class="fas fa-info-circle mr-2"></i>Status
            </a>
            <a href="?action=sync" 
               class="px-4 py-2 rounded-lg whitespace-nowrap <?= $action === 'sync' ? 'bg-blue-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' ?>">
                <i class="fas fa-sync mr-2"></i>Sincronizar
            </a>
            <a href="?action=logs" 
               class="px-4 py-2 rounded-lg whitespace-nowrap <?= $action === 'logs' ? 'bg-blue-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' ?>">
                <i class="fas fa-file-alt mr-2"></i>Logs
            </a>
        </nav>
    </div>

    <!-- Mensagem de Feedback -->
    <?php if ($message): ?>
    <div class="mb-6 p-4 rounded-lg <?= $message['type'] === 'success' ? 'bg-green-100 border border-green-300 text-green-700 dark:bg-green-900/20 dark:border-green-800 dark:text-green-300' : 'bg-red-100 border border-red-300 text-red-700 dark:bg-red-900/20 dark:border-red-800 dark:text-red-300' ?>">
        <i class="fas fa-<?= $message['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?> mr-2"></i>
        <?= htmlspecialchars($message['text']) ?>
    </div>
    <?php endif; ?>

    <!-- Conteúdo baseado na ação -->
    <?php switch ($action):
        case 'dashboard': ?>
    <!-- Dashboard -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6" id="stats-grid">
        <?php
        $primaryStatus = $stats['primary_connection'];
        $secondaryStatus = $stats['secondary_connection'];
        $syncEnabled = $stats['sync_enabled'];
        $queueSize = $stats['sync_queue_size'];
        ?>

        <!-- Conexão SQLite -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
            <div class="flex items-center">
                <div class="p-3 rounded-full <?= $primaryStatus === 'connected' ? 'bg-green-100 dark:bg-green-900/20' : 'bg-red-100 dark:bg-red-900/20' ?>">
                    <i class="fas fa-database text-2xl <?= $primaryStatus === 'connected' ? 'text-green-600' : 'text-red-600' ?>"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">SQLite</h3>
                    <p class="text-sm <?= $primaryStatus === 'connected' ? 'text-green-600' : 'text-red-600' ?>">
                        <?= ucfirst($primaryStatus) ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Conexão MySQL -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
            <div class="flex items-center">
                <div class="p-3 rounded-full <?= $secondaryStatus === 'connected' ? 'bg-green-100 dark:bg-green-900/20' : 'bg-red-100 dark:bg-red-900/20' ?>">
                    <i class="fas fa-server text-2xl <?= $secondaryStatus === 'connected' ? 'text-green-600' : 'text-red-600' ?>"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">MySQL</h3>
                    <p class="text-sm <?= $secondaryStatus === 'connected' ? 'text-green-600' : 'text-red-600' ?>">
                        <?= ucfirst($secondaryStatus) ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Status de Sincronização -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
            <div class="flex items-center">
                <div class="p-3 rounded-full <?= $syncEnabled ? 'bg-blue-100 dark:bg-blue-900/20' : 'bg-gray-100 dark:bg-gray-700' ?>">
                    <i class="fas fa-sync-alt text-2xl <?= $syncEnabled ? 'text-blue-600' : 'text-gray-600' ?>"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">Sincronização</h3>
                    <p class="text-sm <?= $syncEnabled ? 'text-blue-600' : 'text-gray-600' ?>">
                        <?= $syncEnabled ? 'Ativa' : 'Inativa' ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Queue Size -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 dark:bg-yellow-900/20">
                    <i class="fas fa-list text-2xl text-yellow-600"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300">Queue</h3>
                    <p class="text-sm text-yellow-600">
                        <?= $queueSize ?> itens
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Ações Rápidas -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
            <i class="fas fa-bolt mr-2 text-yellow-500"></i>Ações Rápidas
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <button onclick="executeSyncAction('create_schema')" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-lg transition-colors duration-200">
                <i class="fas fa-table mr-2"></i>Criar Esquema MySQL
            </button>
            <button onclick="executeSyncAction('quick_sync')" 
                    class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-3 rounded-lg transition-colors duration-200">
                <i class="fas fa-bolt mr-2"></i>Sincronização Rápida
            </button>
            <button onclick="executeSyncAction('full_sync')" 
                    class="w-full bg-orange-600 hover:bg-orange-700 text-white px-4 py-3 rounded-lg transition-colors duration-200">
                <i class="fas fa-sync mr-2"></i>Sincronização Completa
            </button>
            <button onclick="executeSyncAction('process_queue')" 
                    class="w-full bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-3 rounded-lg transition-colors duration-200">
                <i class="fas fa-play mr-2"></i>Processar Queue
            </button>
        </div>
    </div>

    <!-- Widget de Status em Tempo Real -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
            <i class="fas fa-chart-line mr-2 text-green-600"></i>Status em Tempo Real
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded">
                <div class="text-2xl font-bold text-blue-600" id="live-primary">
                    <?= $primaryStatus === 'connected' ? '✓' : '✗' ?>
                </div>
                <div class="text-sm text-gray-600 dark:text-gray-400">SQLite</div>
            </div>
            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded">
                <div class="text-2xl font-bold text-green-600" id="live-secondary">
                    <?= $secondaryStatus === 'connected' ? '✓' : '✗' ?>
                </div>
                <div class="text-sm text-gray-600 dark:text-gray-400">MySQL</div>
            </div>
            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded">
                <div class="text-2xl font-bold text-yellow-600" id="live-queue"><?= $queueSize ?></div>
                <div class="text-sm text-gray-600 dark:text-gray-400">Queue</div>
            </div>
            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded">
                <div class="text-2xl font-bold text-purple-600" id="live-sync">
                    <?= $syncEnabled ? 'ON' : 'OFF' ?>
                </div>
                <div class="text-sm text-gray-600 dark:text-gray-400">Sync</div>
            </div>
        </div>
        <div class="mt-4 text-center">
            <small class="text-gray-500 dark:text-gray-400">
                <i class="fas fa-clock mr-1"></i>Atualizado a cada 10 segundos
            </small>
        </div>
    </div>

    <?php break;
        case 'status': ?>
    <!-- Status Detalhado -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
            <i class="fas fa-info-circle mr-2 text-blue-600"></i>Status Detalhado do Sistema
        </h2>

        <div class="space-y-4">
            <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded">
                <span class="font-medium text-gray-700 dark:text-gray-300">Conexão Primária (SQLite):</span>
                <span class="px-3 py-1 rounded-full text-sm <?= $stats['primary_connection'] === 'connected' ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-300' ?>">
                    <?= ucfirst($stats['primary_connection']) ?>
                </span>
            </div>
            <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded">
                <span class="font-medium text-gray-700 dark:text-gray-300">Conexão Secundária (MySQL):</span>
                <span class="px-3 py-1 rounded-full text-sm <?= $stats['secondary_connection'] === 'connected' ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-300' ?>">
                    <?= ucfirst($stats['secondary_connection']) ?>
                </span>
            </div>
            <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded">
                <span class="font-medium text-gray-700 dark:text-gray-300">Sincronização Ativa:</span>
                <span class="px-3 py-1 rounded-full text-sm <?= $stats['sync_enabled'] ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-300' ?>">
                    <?= $stats['sync_enabled'] ? 'Sim' : 'Não' ?>
                </span>
            </div>
            <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded">
                <span class="font-medium text-gray-700 dark:text-gray-300">Itens na Queue:</span>
                <span class="px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-300">
                    <?= $stats['sync_queue_size'] ?>
                </span>
            </div>
            <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded">
                <span class="font-medium text-gray-700 dark:text-gray-300">Modo de Sincronização:</span>
                <span class="px-3 py-1 rounded-full text-sm bg-purple-100 text-purple-800 dark:bg-purple-900/20 dark:text-purple-300">
                    <?= ucfirst($stats['config_mode']) ?>
                </span>
            </div>
            <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded">
                <span class="font-medium text-gray-700 dark:text-gray-300">Direção:</span>
                <span class="px-3 py-1 rounded-full text-sm bg-indigo-100 text-indigo-800 dark:bg-indigo-900/20 dark:text-indigo-300">
                    <?= str_replace('_', ' → ', ucfirst($stats['config_direction'])) ?>
                </span>
            </div>
        </div>
    </div>

    <?php break;
        case 'sync': ?>
    <!-- Sincronização Manual -->
    <div class="space-y-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                <i class="fas fa-sync mr-2 text-green-600"></i>Sincronização Manual
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Sincronização Rápida -->
                <div class="border dark:border-gray-600 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">Sincronização Rápida</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">Processa apenas os itens pendentes na queue. Mais rápido e menos intensivo.</p>
                    <button onclick="executeSyncAction('quick_sync')" 
                            class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        <i class="fas fa-bolt mr-2"></i>Executar Sincronização Rápida
                    </button>
                </div>

                <!-- Sincronização Completa -->
                <div class="border dark:border-gray-600 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">Sincronização Completa</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">Sincroniza todos os dados do SQLite para o MySQL. Pode demorar vários minutos.</p>
                    <button onclick="executeSyncAction('full_sync')" 
                            class="w-full bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        <i class="fas fa-sync mr-2"></i>Executar Sincronização Completa
                    </button>
                </div>

                <!-- Criar Esquema -->
                <div class="border dark:border-gray-600 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">Criar Esquema MySQL</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">Cria todas as tabelas necessárias no MySQL baseadas na estrutura SQLite.</p>
                    <button onclick="executeSyncAction('create_schema')" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        <i class="fas fa-table mr-2"></i>Criar Esquema
                    </button>
                </div>

                <!-- Processar Queue -->
                <div class="border dark:border-gray-600 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-2">Processar Queue</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">Processa todos os itens pendentes na queue de sincronização.</p>
                    <button onclick="executeSyncAction('process_queue')" 
                            class="w-full bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        <i class="fas fa-play mr-2"></i>Processar Queue
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?php break;
        case 'logs': ?>
    <!-- Logs de Sincronização -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
            <i class="fas fa-file-alt mr-2 text-orange-600"></i>Logs de Sincronização
        </h2>

        <?php
        $logFile = __DIR__ . '/../../../logs/database_sync.log';
        if (file_exists($logFile)):
            $logs = array_slice(array_reverse(file($logFile)), 0, 100);
        ?>
        <div class="bg-black text-green-400 p-4 rounded-lg font-mono text-sm max-h-96 overflow-y-auto">
            <?php foreach ($logs as $line): ?>
            <div class="mb-1"><?= htmlspecialchars(trim($line)) ?></div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-8 text-gray-500 dark:text-gray-400">
            <i class="fas fa-file-alt text-4xl mb-2"></i>
            <p>Nenhum log de sincronização encontrado.</p>
        </div>
        <?php endif; ?>
    </div>

    <?php break;
    endswitch; ?>
</div>

<!-- Loading Modal -->
<div id="loadingModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-sm mx-4">
        <div class="flex items-center">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mr-4"></div>
            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Processando...</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">Aguarde enquanto a operação é executada.</p>
            </div>
        </div>
    </div>
</div>

<script>
// Função para executar ações de sincronização via AJAX
async function executeSyncAction(action) {
    const confirmActions = {
        'full_sync': 'Executar sincronização completa? Isso pode demorar vários minutos.',
        'create_schema': 'Criar esquema MySQL? Isso irá recriar todas as tabelas.',
    };
    
    if (confirmActions[action] && !confirm(confirmActions[action])) {
        return;
    }
    
    showLoading();
    
    try {
        const response = await fetch('<?= Router::url('/admin/sync-action') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=${action}`
        });
        
        const data = await response.json();
        
        hideLoading();
        
        if (data.success) {
            showAlert('success', data.message);
            if (window.location.href.indexOf('action=dashboard') !== -1 || window.location.href.indexOf('action=') === -1) {
                refreshStatus();
            }
        } else {
            showAlert('error', data.message);
        }
    } catch (error) {
        hideLoading();
        showAlert('error', 'Erro de comunicação: ' + error.message);
    }
}

// Atualizar status via AJAX
async function refreshStatus() {
    try {
        const response = await fetch('<?= Router::url('/admin/sync-status') ?>?json=1');
        const data = await response.json();
        
        if (data.success) {
            updateStatusDisplays(data.stats);
        }
    } catch (error) {
        console.error('Erro ao atualizar status:', error);
    }
}

// Atualizar displays de status
function updateStatusDisplays(stats) {
    const primaryEl = document.getElementById('live-primary');
    const secondaryEl = document.getElementById('live-secondary');
    const queueEl = document.getElementById('live-queue');
    const syncEl = document.getElementById('live-sync');
    
    if (primaryEl) primaryEl.textContent = stats.primary_connection === 'connected' ? '✓' : '✗';
    if (secondaryEl) secondaryEl.textContent = stats.secondary_connection === 'connected' ? '✓' : '✗';
    if (queueEl) queueEl.textContent = stats.sync_queue_size;
    if (syncEl) syncEl.textContent = stats.sync_enabled ? 'ON' : 'OFF';
}

// Funções de UI
function showLoading() {
    document.getElementById('loadingModal').classList.remove('hidden');
}

function hideLoading() {
    document.getElementById('loadingModal').classList.add('hidden');
}

function showAlert(type, message) {
    // Criar elemento de alerta temporário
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
    
    // Remover automaticamente após 5 segundos
    setTimeout(() => {
        if (alertDiv.parentElement) {
            alertDiv.remove();
        }
    }, 5000);
}

// Auto-refresh para dashboard
<?php if ($action === 'dashboard'): ?>
setInterval(refreshStatus, 10000); // A cada 10 segundos
<?php endif; ?>
</script>