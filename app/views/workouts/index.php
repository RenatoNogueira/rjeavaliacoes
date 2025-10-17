<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Treinos</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Gerencie os planos de treino dos seus clientes</p>
        </div>
        <a href="<?= Router::url('/workouts/create') ?>"
            class="bg-green-600 hover:bg-green-700 text-white font-medium py-3 px-6 rounded-lg inline-flex items-center transition-colors duration-200">
            <i class="fas fa-plus mr-2"></i> Novo Treino
        </a>
    </div>

    <!-- Estatísticas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-blue-100 dark:bg-blue-900/30 p-3 rounded-full">
                    <i class="fas fa-dumbbell text-blue-600 dark:text-blue-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total de Treinos</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-gray-100"><?= $stats['total'] ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-green-100 dark:bg-green-900/30 p-3 rounded-full">
                    <i class="fas fa-play text-green-600 dark:text-green-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Ativos</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-gray-100"><?= $stats['active'] ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-blue-100 dark:bg-blue-900/30 p-3 rounded-full">
                    <i class="fas fa-clock text-blue-600 dark:text-blue-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Agendados</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-gray-100"><?= $stats['scheduled'] ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-gray-100 dark:bg-gray-700 p-3 rounded-full">
                    <i class="fas fa-check text-gray-600 dark:text-gray-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Finalizados</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-gray-100"><?= $stats['finished'] ?></p>
                </div>
            </div>
        </div>
    </div>

    <?php if (empty($workouts)): ?>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-12 text-center">
            <div class="max-w-md mx-auto">
                <i class="fas fa-dumbbell text-gray-400 text-6xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-2">Nenhum treino encontrado</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6">
                    Comece criando seu primeiro plano de treino para um cliente
                </p>
                <a href="<?= Router::url('/workouts/create') ?>"
                    class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg inline-flex items-center transition-colors duration-200">
                    <i class="fas fa-plus mr-2"></i> Criar Primeiro Treino
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Cliente
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Objetivo
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Duração/Frequência
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Período
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Status
                            </th>
                            <th
                                class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Ações
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        <?php foreach ($workouts as $workout): ?>
                            <?php
                            $workoutObj = new Workout();
                            $workoutObj->data_inicio = $workout['data_inicio'];
                            $workoutObj->data_fim = $workout['data_fim'];
                            ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <?php if ($workout['cliente_foto']): ?>
                                            <img src="./public/uploads/<?= $workout['cliente_foto'] ?>" alt="Foto" alt="Foto"
                                                class="h-10 w-10 rounded-full object-cover mr-3">
                                        <?php else: ?>
                                            <div
                                                class="h-10 w-10 rounded-full bg-gray-200 dark:bg-gray-600 flex items-center justify-center mr-3">
                                                <i class="fas fa-user text-gray-400 text-sm"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                <?= htmlspecialchars($workout['cliente_nome']) ?>
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                <?php if ($workout['imc']): ?>
                                                    IMC: <?= number_format($workout['imc'], 1) ?>
                                                    <?php if ($workout['percentual_gordura']): ?>
                                                        | <?= number_format($workout['percentual_gordura'], 1) ?>% gordura
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    Treino sem avaliação física
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 dark:text-gray-100">
                                        <?= htmlspecialchars($workout['objetivo']) ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 dark:text-gray-100">
                                        <?= $workout['duracao'] ?> min
                                    </div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        <?= $workout['dias_semana'] ?> dias/semana
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 dark:text-gray-100">
                                        <?= date('d/m/Y', strtotime($workout['data_inicio'])) ?>
                                    </div>
                                    <?php if ($workout['data_fim']): ?>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            até <?= date('d/m/Y', strtotime($workout['data_fim'])) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex px-2 py-1 text-xs font-semibold rounded-full <?= $workoutObj->getStatusClass() ?>">
                                        <?= $workoutObj->getStatusText() ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                    <a href="<?= Router::url('/workouts/' . $workout['id']) ?>"
                                        class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= Router::url('/workouts/' . $workout['id'] . '/edit') ?>"
                                        class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button
                                        onclick="confirmDelete(<?= $workout['id'] ?>, '<?= htmlspecialchars($workout['cliente_nome']) ?>')"
                                        class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Modal de confirmação de exclusão -->
<div id="deleteModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg max-w-md w-full">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-2">
                Confirmar Exclusão
            </h3>
            <p class="text-gray-600 dark:text-gray-400 mb-4">
                Tem certeza que deseja excluir o treino do cliente <strong id="clienteName"></strong>?
                Esta ação não pode ser desfeita.
            </p>
            <div class="flex justify-end space-x-4">
                <button onclick="closeDeleteModal()"
                    class="px-4 py-2 text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200">
                    Cancelar
                </button>
                <form id="deleteForm" method="POST" class="inline">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg">
                        Excluir
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDelete(workoutId, clienteName) {
        document.getElementById('clienteName').textContent = clienteName;
        document.getElementById('deleteForm').action = '<?= Router::url('/workouts/') ?>' + workoutId + '/delete';
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }

    // Fechar modal com ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDeleteModal();
        }
    });

    // Fechar modal clicando fora
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });
</script>