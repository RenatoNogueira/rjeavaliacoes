<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div class="flex items-center space-x-4">
            <a href="<?= Router::url('/workouts') ?>"
                class="text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300">
                <i class="fas fa-arrow-left text-lg"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Detalhes do Treino</h1>
        </div>
        <div class="flex space-x-2">
            <a href="<?= Router::url('/workouts/' . $workout['id'] . '/edit') ?>"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg inline-flex items-center transition-colors duration-200">
                <i class="fas fa-edit mr-2"></i> Editar
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Informações do Cliente e Status -->
        <div class="lg:col-span-1">
            <!-- Cliente -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-user mr-2 text-green-600"></i>
                    Cliente
                </h2>

                <div class="flex items-center space-x-4">
                    <?php if ($workout['cliente_foto']): ?>
                    <img src="/DRM/public/uploads/<?= $workout['cliente_foto'] ?>" alt="Foto"
                        class="h-16 w-16 rounded-full object-cover">
                    <?php else: ?>
                    <div class="h-16 w-16 rounded-full bg-gray-200 dark:bg-gray-600 flex items-center justify-center">
                        <i class="fas fa-user text-gray-400 text-2xl"></i>
                    </div>
                    <?php endif; ?>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                            <?= htmlspecialchars($workout['cliente_nome']) ?>
                        </h3>
                        <?php if ($workout['cliente_sexo']): ?>
                        <p class="text-gray-600 dark:text-gray-400">
                            <?= ucfirst($workout['cliente_sexo']) ?>
                            <?php if ($workout['data_nascimento']): ?>
                            - <?= date_diff(date_create($workout['data_nascimento']), date_create('today'))->y ?> anos
                            <?php endif; ?>
                        </p>
                        <?php endif; ?>
                        <?php if ($workout['telefone'] || $workout['email']): ?>
                        <div class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                            <?php if ($workout['telefone']): ?>
                            <p><i class="fas fa-phone text-xs mr-1"></i><?= htmlspecialchars($workout['telefone']) ?>
                            </p>
                            <?php endif; ?>
                            <?php if ($workout['email']): ?>
                            <p><i class="fas fa-envelope text-xs mr-1"></i><?= htmlspecialchars($workout['email']) ?>
                            </p>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($workout['avaliacao_id']): ?>
                <div class="mt-4 p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                    <h4 class="text-sm font-medium text-blue-800 dark:text-blue-300 mb-2">
                        <i class="fas fa-chart-line mr-1"></i> Dados da Avaliação
                    </h4>
                    <div class="text-sm text-blue-700 dark:text-blue-300 space-y-1">
                        <p>Data: <?= date('d/m/Y', strtotime($workout['data_avaliacao'])) ?></p>
                        <?php if ($workout['peso']): ?>
                        <p>Peso: <?= number_format($workout['peso'], 1) ?> kg</p>
                        <?php endif; ?>
                        <?php if ($workout['altura']): ?>
                        <p>Altura: <?= $workout['altura'] ?> cm</p>
                        <?php endif; ?>
                        <?php if ($workout['imc']): ?>
                        <p>IMC: <?= number_format($workout['imc'], 1) ?></p>
                        <?php endif; ?>
                        <?php if ($workout['percentual_gordura']): ?>
                        <p>% Gordura: <?= number_format($workout['percentual_gordura'], 1) ?>%</p>
                        <?php endif; ?>
                    </div>
                    <a href="<?= Router::url('/evaluations/' . $workout['avaliacao_id']) ?>"
                        class="inline-flex items-center text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm mt-2">
                        <i class="fas fa-external-link-alt mr-1"></i> Ver Avaliação Completa
                    </a>
                </div>
                <?php endif; ?>
            </div>

            <!-- Status e Informações Básicas -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-info-circle mr-2 text-green-600"></i>
                    Informações
                </h3>

                <div class="space-y-4">
                    <div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Status:</span>
                        <div class="mt-1">
                            <span
                                class="inline-flex px-3 py-1 text-sm font-semibold rounded-full <?= $workoutObj->getStatusClass() ?>">
                                <?= $workoutObj->getStatusText() ?>
                            </span>
                        </div>
                    </div>

                    <div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Objetivo:</span>
                        <p class="text-gray-800 dark:text-gray-200"><?= htmlspecialchars($workout['objetivo']) ?></p>
                    </div>

                    <div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Duração:</span>
                        <p class="text-gray-800 dark:text-gray-200"><?= $workout['duracao'] ?> minutos</p>
                    </div>

                    <div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Frequência:</span>
                        <p class="text-gray-800 dark:text-gray-200"><?= $workout['dias_semana'] ?> dias por semana</p>
                    </div>

                    <div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Período:</span>
                        <p class="text-gray-800 dark:text-gray-200">
                            <?= date('d/m/Y', strtotime($workout['data_inicio'])) ?>
                            <?php if ($workout['data_fim']): ?>
                            até <?= date('d/m/Y', strtotime($workout['data_fim'])) ?>
                            <?php else: ?>
                            (sem data de término)
                            <?php endif; ?>
                        </p>
                    </div>

                    <div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Criado em:</span>
                        <p class="text-gray-800 dark:text-gray-200">
                            <?= date('d/m/Y H:i', strtotime($workout['created_at'])) ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Plano de Treino e Observações -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Plano de Treino -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-dumbbell mr-2 text-green-600"></i>
                    Plano de Treino
                </h3>

                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                    <pre
                        class="whitespace-pre-wrap text-sm text-gray-700 dark:text-gray-300 leading-relaxed"><?= htmlspecialchars($workout['treino']) ?></pre>
                </div>

                <!-- Botão para imprimir ou copiar -->
                <div class="flex space-x-2 mt-4">
                    <button onclick="printWorkout()"
                        class="bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium py-2 px-3 rounded-lg transition-colors duration-200">
                        <i class="fas fa-print mr-1"></i> Imprimir
                    </button>
                    <button onclick="copyWorkout()"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 px-3 rounded-lg transition-colors duration-200">
                        <i class="fas fa-copy mr-1"></i> Copiar
                    </button>
                </div>
            </div>

            <!-- Observações -->
            <?php if ($workout['observacoes']): ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-sticky-note mr-2 text-orange-600"></i>
                    Observações
                </h3>

                <div class="bg-orange-50 dark:bg-orange-900/20 rounded-lg p-4">
                    <div class="text-gray-700 dark:text-gray-300">
                        <?= nl2br(htmlspecialchars($workout['observacoes'])) ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Ações Rápidas -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-bolt mr-2 text-yellow-600"></i>
                    Ações Rápidas
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="<?= Router::url('/workouts/' . $workout['id'] . '/edit') ?>"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg inline-flex items-center justify-center transition-colors duration-200">
                        <i class="fas fa-edit mr-2"></i> Editar Treino
                    </a>

                    <a href="<?= Router::url('/clients/' . $workout['cliente_id']) ?>"
                        class="bg-green-600 hover:bg-green-700 text-white font-medium py-3 px-4 rounded-lg inline-flex items-center justify-center transition-colors duration-200">
                        <i class="fas fa-user mr-2"></i> Ver Cliente
                    </a>

                    <?php if ($workout['avaliacao_id']): ?>
                    <a href="<?= Router::url('/evaluations/' . $workout['avaliacao_id']) ?>"
                        class="bg-purple-600 hover:bg-purple-700 text-white font-medium py-3 px-4 rounded-lg inline-flex items-center justify-center transition-colors duration-200">
                        <i class="fas fa-chart-line mr-2"></i> Ver Avaliação
                    </a>
                    <?php endif; ?>

                    <button onclick="shareWorkout()"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-3 px-4 rounded-lg inline-flex items-center justify-center transition-colors duration-200">
                        <i class="fas fa-share mr-2"></i> Compartilhar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para compartilhar -->
<div id="shareModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg max-w-md w-full">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                Compartilhar Treino
            </h3>
            <p class="text-gray-600 dark:text-gray-400 mb-4">
                Use o link abaixo para compartilhar este treino:
            </p>
            <div class="bg-gray-50 dark:bg-gray-700 rounded p-3 mb-4">
                <input type="text" id="shareUrl" readonly value="<?= Router::url('/workouts/' . $workout['id']) ?>"
                    class="w-full bg-transparent text-sm text-gray-700 dark:text-gray-300">
            </div>
            <div class="flex justify-end space-x-4">
                <button onclick="closeShareModal()"
                    class="px-4 py-2 text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200">
                    Fechar
                </button>
                <button onclick="copyShareUrl()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                    Copiar Link
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function printWorkout() {
    const workoutContent = document.querySelector('pre').textContent;
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
            <head>
                <title>Treino - <?= htmlspecialchars($workout['cliente_nome']) ?></title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 20px; }
                    h1 { color: #333; border-bottom: 2px solid #ddd; padding-bottom: 10px; }
                    .info { background: #f5f5f5; padding: 15px; margin: 10px 0; border-radius: 5px; }
                    .workout { background: #fff; border: 1px solid #ddd; padding: 20px; margin: 10px 0; border-radius: 5px; }
                    pre { white-space: pre-wrap; font-family: Arial, sans-serif; }
                </style>
            </head>
            <body>
                <h1>Plano de Treino</h1>
                <div class="info">
                    <strong>Cliente:</strong> <?= htmlspecialchars($workout['cliente_nome']) ?><br>
                    <strong>Objetivo:</strong> <?= htmlspecialchars($workout['objetivo']) ?><br>
                    <strong>Duração:</strong> <?= $workout['duracao'] ?> minutos<br>
                    <strong>Frequência:</strong> <?= $workout['dias_semana'] ?> dias por semana<br>
                    <strong>Período:</strong> <?= date('d/m/Y', strtotime($workout['data_inicio'])) ?><?= $workout['data_fim'] ? ' até ' . date('d/m/Y', strtotime($workout['data_fim'])) : '' ?>
                </div>
                <div class="workout">
                    <pre>${workoutContent}</pre>
                </div>
            </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}

function copyWorkout() {
    const workoutContent = document.querySelector('pre').textContent;
    navigator.clipboard.writeText(workoutContent).then(() => {
        alert('Treino copiado para a área de transferência!');
    }).catch(() => {
        // Fallback para navegadores mais antigos
        const textarea = document.createElement('textarea');
        textarea.value = workoutContent;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
        alert('Treino copiado para a área de transferência!');
    });
}

function shareWorkout() {
    document.getElementById('shareModal').classList.remove('hidden');
}

function closeShareModal() {
    document.getElementById('shareModal').classList.add('hidden');
}

function copyShareUrl() {
    const shareUrl = document.getElementById('shareUrl');
    shareUrl.select();
    document.execCommand('copy');
    alert('Link copiado para a área de transferência!');
    closeShareModal();
}

// Fechar modal com ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeShareModal();
    }
});

// Fechar modal clicando fora
document.getElementById('shareModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeShareModal();
    }
});
</script>