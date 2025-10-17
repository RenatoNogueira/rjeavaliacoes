<style>
/* Estilos adicionais para o modal de exclusão */
#deleteModal {
    z-index: 9999;
}

#deleteModal .modal-content {
    animation: modalFadeIn 0.3s ease-out;
}

@keyframes modalFadeIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }

    to {
        opacity: 1;
        transform: scale(1);
    }
}

/* Garantir que o backdrop funcione corretamente */
#deleteModal.hidden {
    display: none !important;
}
</style>

<div class="container mx-auto px-4 py-8">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Avaliações Físicas</h1>
        <a href="<?= Router::url('/evaluations/create') ?>"
            class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg inline-flex items-center transition-colors duration-200">
            <i class="fas fa-plus mr-2"></i> Nova Avaliação
        </a>
    </div>

    <!-- Filtros -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6 dark:bg-gray-800 transition-colors duration-200">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="client_search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Buscar Cliente
                </label>
                <input type="text" id="client_search" name="client_search"
                    value="<?= htmlspecialchars($client_search ?? '') ?>" placeholder="Nome do cliente..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>

            <div>
                <label for="date_from" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Data Inicial
                </label>
                <input type="date" id="date_from" name="date_from" value="<?= htmlspecialchars($date_from ?? '') ?>"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>

            <div class="flex items-end">
                <button type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-search mr-2"></i> Filtrar
                </button>
            </div>
        </form>
    </div>

    <?php if (empty($evaluations)): ?>
    <div class="bg-white rounded-lg shadow-md p-8 text-center dark:bg-gray-800">
        <div class="mx-auto w-24 h-24 mb-4 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
            <i class="fas fa-clipboard-list text-4xl text-gray-400 dark:text-gray-500"></i>
        </div>
        <h3 class="text-xl font-medium text-gray-700 mb-2 dark:text-gray-300">Nenhuma avaliação encontrada</h3>
        <p class="text-gray-500 dark:text-gray-400 mb-6">Comece criando a primeira avaliação física.</p>
        <a href="<?= Router::url('/evaluations/create') ?>"
            class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-medium inline-flex items-center">
            <i class="fas fa-plus mr-2"></i> Nova Avaliação
        </a>
    </div>
    <?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($evaluations as $evaluation): ?>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center">
                    <?php if ($evaluation->cliente_foto): ?>
                    <img src="./public/uploads/<?= $evaluation->cliente_foto ?>" alt="Foto"
                        alt="<?= htmlspecialchars($evaluation->cliente_nome ?? '') ?>"
                        class="w-12 h-12 rounded-full object-cover border-2 border-gray-200 dark:border-gray-600 mr-3">
                    <?php else: ?>
                    <div
                        class="w-12 h-12 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center border-2 border-gray-300 dark:border-gray-600 mr-3">
                        <i class="fas fa-user text-gray-400 dark:text-gray-500"></i>
                    </div>
                    <?php endif; ?>
                    <div>
                        <h3 class="font-semibold text-gray-800 dark:text-gray-100">
                            <?= htmlspecialchars($evaluation->cliente_nome ?? 'Cliente não encontrado') ?>
                        </h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            <?= date('d/m/Y H:i', strtotime($evaluation->data_avaliacao)) ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-2 mb-4">
                <?php if ($evaluation->peso): ?>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600 dark:text-gray-400">Peso:</span>
                    <span class="font-medium text-gray-800 dark:text-gray-200"><?= $evaluation->peso ?> kg</span>
                </div>
                <?php endif; ?>

                <?php if ($evaluation->altura): ?>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600 dark:text-gray-400">Altura:</span>
                    <span class="font-medium text-gray-800 dark:text-gray-200"><?= $evaluation->altura ?> cm</span>
                </div>
                <?php endif; ?>

                <?php if ($evaluation->imc): ?>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600 dark:text-gray-400">IMC:</span>
                    <span
                        class="font-medium text-gray-800 dark:text-gray-200"><?= number_format($evaluation->imc, 2) ?></span>
                </div>
                <?php endif; ?>
            </div>

            <div class="flex justify-between items-center pt-4 border-t border-gray-200 dark:border-gray-700">
                <div class="flex space-x-2">
                    <a href="<?= Router::url('/evaluations/' . $evaluation->id) ?>"
                        class="text-green-600 hover:text-green-800 dark:text-green-400 text-sm font-medium">
                        <i class="fas fa-eye mr-1"></i> Detalhes
                    </a>
                    <a href="<?= Router::url('/evaluations/' . $evaluation->id . '/edit') ?>"
                        class="text-blue-600 hover:text-blue-800 dark:text-blue-400 text-sm font-medium">
                        <i class="fas fa-edit mr-1"></i> Editar
                    </a>
                    <button type="button"
                        onclick="confirmDeleteEvaluation(<?= $evaluation->id ?>, '<?= htmlspecialchars($evaluation->cliente_nome ?? '', ENT_QUOTES) ?>')"
                        class="text-red-600 hover:text-red-800 dark:text-red-400 text-sm font-medium">
                        <i class="fas fa-trash mr-1"></i> Excluir
                    </button>
                </div>
                <span class="text-xs text-gray-500">#{<?= $evaluation->id ?>}</span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<!-- Modal de Confirmação de Exclusão -->
<div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="modal-content relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 dark:bg-red-900/20">
                <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 text-xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mt-4">Confirmar Exclusão</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Tem certeza que deseja excluir a avaliação do cliente <strong id="clientName"></strong>?
                </p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    Esta ação não pode ser desfeita.
                </p>
            </div>
            <div class="flex justify-center space-x-4 mt-4">
                <button type="button" onclick="closeDeleteModal()"
                    class="px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300">
                    Cancelar
                </button>
                <form id="deleteForm" method="POST" class="inline">
                    <input type="hidden" name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-300">
                        <i class="fas fa-trash mr-2"></i>Excluir
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDeleteEvaluation(evaluationId, clientName) {
    document.getElementById('clientName').textContent = clientName || 'Cliente não identificado';
    document.getElementById('deleteForm').action = '<?= Router::url('/evaluations/') ?>' + evaluationId + '/delete';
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

// Fechar modal com ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !document.getElementById('deleteModal').classList.contains('hidden')) {
        closeDeleteModal();
    }
});
</script>