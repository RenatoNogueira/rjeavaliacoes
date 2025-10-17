<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Agendamentos</h1>
        <a href="<?= Router::url('/appointments/create') ?>"
            class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-600 dark:hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg inline-flex items-center transition-colors duration-200">
            <i class="fas fa-plus mr-2"></i> Novo Agendamento
        </a>
    </div>

    <!-- Filtros e busca -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6 dark:bg-gray-800 transition-colors duration-200">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Buscar Cliente
                </label>
                <input type="text" id="search" name="search" value="<?= htmlspecialchars($search ?? '') ?>"
                    placeholder="Nome do cliente..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Status
                </label>
                <select id="status" name="status"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">Todos</option>
                    <option value="agendado" <?= ($status ?? '') === 'agendado' ? 'selected' : '' ?>>Agendado</option>
                    <option value="confirmado" <?= ($status ?? '') === 'confirmado' ? 'selected' : '' ?>>Confirmado
                    </option>
                    <option value="realizado" <?= ($status ?? '') === 'realizado' ? 'selected' : '' ?>>Realizado
                    </option>
                    <option value="cancelado" <?= ($status ?? '') === 'cancelado' ? 'selected' : '' ?>>Cancelado
                    </option>
                </select>
            </div>

            <div>
                <label for="date_from" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Data Inicial
                </label>
                <input type="date" id="date_from" name="date_from" value="<?= htmlspecialchars($date_from ?? '') ?>"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>

            <div class="flex items-end">
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-search mr-2"></i> Filtrar
                </button>
            </div>
        </form>

        <?php if (!empty($search) || !empty($status) || !empty($date_from)): ?>
            <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                <a href="<?= Router::url('/appointments') ?>"
                    class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">
                    <i class="fas fa-times mr-1"></i> Limpar filtros
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Estatísticas rápidas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 text-center">
            <div class="text-2xl font-bold text-blue-600 mb-2"><?= $stats['total'] ?? 0 ?></div>
            <div class="text-sm text-gray-600 dark:text-gray-400">Total</div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 text-center">
            <div class="text-2xl font-bold text-yellow-600 mb-2"><?= $stats['agendado'] ?? 0 ?></div>
            <div class="text-sm text-gray-600 dark:text-gray-400">Agendados</div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 text-center">
            <div class="text-2xl font-bold text-green-600 mb-2"><?= $stats['confirmado'] ?? 0 ?></div>
            <div class="text-sm text-gray-600 dark:text-gray-400">Confirmados</div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 text-center">
            <div class="text-2xl font-bold text-purple-600 mb-2"><?= $stats['realizado'] ?? 0 ?></div>
            <div class="text-sm text-gray-600 dark:text-gray-400">Realizados</div>
        </div>
    </div>

    <?php if (empty($appointments)): ?>
        <!-- Estado vazio -->
        <div class="bg-white rounded-lg shadow-md p-8 text-center dark:bg-gray-800 transition-colors duration-200">
            <div class="mx-auto w-24 h-24 mb-4 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                <i class="fas fa-calendar text-4xl text-gray-400 dark:text-gray-500"></i>
            </div>
            <h3 class="text-xl font-medium text-gray-700 mb-2 dark:text-gray-300">
                Nenhum agendamento encontrado
            </h3>
            <p class="text-gray-500 dark:text-gray-400 mb-6">
                <?= empty($search) && empty($status) ? 'Comece criando seu primeiro agendamento.' : 'Tente ajustar os filtros de busca.' ?>
            </p>
            <a href="<?= Router::url('/appointments/create') ?>"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium inline-flex items-center transition-colors duration-200">
                <i class="fas fa-plus mr-2"></i> Novo Agendamento
            </a>
        </div>
    <?php else: ?>
        <!-- Lista de agendamentos -->
        <div class="space-y-4">
            <?php foreach ($appointments as $appointment): ?>
                <?php
                $statusColors = [
                    'agendado' => 'bg-yellow-50 border-yellow-200 dark:bg-yellow-900/20 dark:border-yellow-800',
                    'confirmado' => 'bg-green-50 border-green-200 dark:bg-green-900/20 dark:border-green-800',
                    'realizado' => 'bg-purple-50 border-purple-200 dark:bg-purple-900/20 dark:border-purple-800',
                    'cancelado' => 'bg-red-50 border-red-200 dark:bg-red-900/20 dark:border-red-800'
                ];

                $statusTextColors = [
                    'agendado' => 'text-yellow-800 dark:text-yellow-200',
                    'confirmado' => 'text-green-800 dark:text-green-200',
                    'realizado' => 'text-purple-800 dark:text-purple-200',
                    'cancelado' => 'text-red-800 dark:text-red-200'
                ];

                $cardClass = $statusColors[$appointment->status] ?? 'bg-white dark:bg-gray-800';
                $statusTextClass = $statusTextColors[$appointment->status] ?? 'text-gray-800 dark:text-gray-200';

                $isUpcoming = strtotime($appointment->data_agendamento) > time();
                $isPast = strtotime($appointment->data_agendamento) < time();
                ?>

                <div class="<?= $cardClass ?> border rounded-lg shadow-md transition-all duration-200 hover:shadow-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <!-- Avatar/Ícone -->
                                <div class="flex-shrink-0">
                                    <?php if (!empty($appointment->client_foto ?? '')): ?>
                                        <img src="./public/uploads/<?= $appointment->client_foto ?>" alt="Foto"
                                            class="w-12 h-12 rounded-full object-cover border-2 border-white dark:border-gray-600 shadow">
                                    <?php else: ?>
                                        <div
                                            class="w-12 h-12 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center border-2 border-white dark:border-gray-600 shadow">
                                            <i class="fas fa-user text-gray-400 dark:text-gray-500"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Informações principais -->
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                                        <?= htmlspecialchars($appointment->cliente_nome ?? 'Cliente não encontrado') ?>
                                    </h3>
                                    <div class="flex items-center space-x-4 text-sm text-gray-600 dark:text-gray-400">
                                        <span class="flex items-center">
                                            <i class="fas fa-calendar mr-1"></i>
                                            <?= date('d/m/Y', strtotime($appointment->data_agendamento)) ?>
                                        </span>
                                        <span class="flex items-center">
                                            <i class="fas fa-clock mr-1"></i>
                                            <?= date('H:i', strtotime($appointment->data_agendamento)) ?>
                                        </span>
                                        <?php if ($appointment->tipo): ?>
                                            <span class="flex items-center">
                                                <i class="fas fa-tag mr-1"></i>
                                                <?= htmlspecialchars($appointment->tipo) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Status e ações -->
                            <div class="flex items-center space-x-4">
                                <!-- Status badge -->
                                <span class="<?= $statusTextClass ?> px-3 py-1 rounded-full text-sm font-medium">
                                    <?= ucfirst($appointment->status) ?>
                                </span>

                                <!-- Ações -->
                                <div class="flex items-center space-x-2">
                                    <a href="<?= Router::url('/appointments/' . $appointment->id) ?>"
                                        class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 p-2 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20"
                                        title="Ver detalhes">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <?php if ($appointment->status === 'agendado' && $isUpcoming): ?>
                                        <form method="POST"
                                            action="<?= Router::url('/appointments/' . $appointment->id . '/confirm') ?>"
                                            class="inline">
                                            <input type="hidden" name="csrf_token"
                                                value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                                            <button type="submit"
                                                class="text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300 p-2 rounded-lg hover:bg-green-50 dark:hover:bg-green-900/20"
                                                title="Confirmar agendamento">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if ($appointment->status === 'confirmado' && $isUpcoming): ?>
                                        <!-- Botão para criar avaliação -->
                                        <a href="<?= Router::url('/appointments/' . $appointment->id . '/evaluation') ?>"
                                            class="text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300 p-2 rounded-lg hover:bg-green-50 dark:hover:bg-green-900/20"
                                            title="Fazer Avaliação">
                                            <i class="fas fa-stethoscope"></i>
                                        </a>

                                        <form method="POST"
                                            action="<?= Router::url('/appointments/' . $appointment->id . '/complete') ?>"
                                            class="inline">
                                            <input type="hidden" name="csrf_token"
                                                value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                                            <button type="submit"
                                                class="text-purple-600 hover:text-purple-800 dark:text-purple-400 dark:hover:text-purple-300 p-2 rounded-lg hover:bg-purple-50 dark:hover:bg-purple-900/20"
                                                title="Marcar como realizado">
                                                <i class="fas fa-clipboard-check"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if (in_array($appointment->status, ['agendado', 'confirmado']) && $isUpcoming): ?>
                                        <a href="<?= Router::url('/appointments/' . $appointment->id . '/edit') ?>"
                                            class="text-yellow-600 hover:text-yellow-800 dark:text-yellow-400 dark:hover:text-yellow-300 p-2 rounded-lg hover:bg-yellow-50 dark:hover:bg-yellow-900/20"
                                            title="Editar agendamento">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form method="POST"
                                            action="<?= Router::url('/appointments/' . $appointment->id . '/cancel') ?>"
                                            class="inline"
                                            onsubmit="return confirm('Tem certeza que deseja cancelar este agendamento?')">
                                            <input type="hidden" name="csrf_token"
                                                value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                                            <button type="submit"
                                                class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 p-2 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20"
                                                title="Cancelar agendamento">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Observações -->
                        <?php if (!empty($appointment->observacoes)): ?>
                            <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    <i class="fas fa-sticky-note mr-1"></i>
                                    <?= nl2br(htmlspecialchars($appointment->observacoes)) ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Paginação -->
        <?php if ($pagination['total_pages'] > 1): ?>
            <div class="mt-8 flex justify-center">
                <nav class="flex items-center space-x-2">
                    <?php if ($pagination['current_page'] > 1): ?>
                        <a href="<?= Router::url('/appointments?' . http_build_query(array_merge($_GET, ['page' => $pagination['current_page'] - 1]))) ?>"
                            class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-700">
                            Anterior
                        </a>
                    <?php endif; ?>

                    <?php for ($i = max(1, $pagination['current_page'] - 2); $i <= min($pagination['total_pages'], $pagination['current_page'] + 2); $i++): ?>
                        <a href="<?= Router::url('/appointments?' . http_build_query(array_merge($_GET, ['page' => $i]))) ?>"
                            class="px-3 py-2 text-sm font-medium <?= $i === $pagination['current_page'] ? 'text-white bg-blue-600 border-blue-600' : 'text-gray-500 bg-white border-gray-300 hover:bg-gray-50' ?> border rounded-md dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-700">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                        <a href="<?= Router::url('/appointments?' . http_build_query(array_merge($_GET, ['page' => $pagination['current_page'] + 1]))) ?>"
                            class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-700">
                            Próxima
                        </a>
                    <?php endif; ?>
                </nav>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>