<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div class="flex items-center space-x-4">
            <a href="<?= Router::url('/appointments') ?>"
                class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                <i class="fas fa-arrow-left text-lg"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Detalhes do Agendamento</h1>
        </div>
        <div class="flex space-x-2">
            <?php if ($appointment->status === 'agendado' && strtotime($appointment->data_agendamento) > time()): ?>
            <form method="POST" action="<?= Router::url('/appointments/' . $appointment->id . '/confirm') ?>"
                class="inline">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg inline-flex items-center transition-colors duration-200">
                    <i class="fas fa-check mr-2"></i> Confirmar
                </button>
            </form>
            <?php endif; ?>

            <?php if ($appointment->status === 'confirmado' && strtotime($appointment->data_agendamento) > time()): ?>
            <form method="POST" action="<?= Router::url('/appointments/' . $appointment->id . '/complete') ?>"
                class="inline">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                <button type="submit"
                    class="bg-purple-600 hover:bg-purple-700 text-white font-medium py-2 px-4 rounded-lg inline-flex items-center transition-colors duration-200">
                    <i class="fas fa-clipboard-check mr-2"></i> Marcar como Realizado
                </button>
            </form>
            <?php endif; ?>

            <?php if (in_array($appointment->status, ['agendado', 'confirmado']) && strtotime($appointment->data_agendamento) > time()): ?>
            <a href="<?= Router::url('/appointments/' . $appointment->id . '/edit') ?>"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg inline-flex items-center transition-colors duration-200">
                <i class="fas fa-edit mr-2"></i> Editar
            </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Informações do Cliente -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-user mr-2 text-blue-600"></i>
                    Cliente
                </h2>

                <div class="flex items-center space-x-4 mb-4">

                    <?php if ($client && $client->foto): ?>
                    <img src="/DRM/public/uploads/<?= $client->foto ?>" alt="<?= htmlspecialchars($client->nome) ?>"
                        class="w-16 h-16 rounded-full object-cover border-2 border-gray-200 dark:border-gray-600">
                    <?php else: ?>
                    <div
                        class="w-16 h-16 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center border-2 border-gray-300 dark:border-gray-600">
                        <i class="fas fa-user text-gray-400 dark:text-gray-500 text-2xl"></i>
                    </div>
                    <?php endif; ?>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                            <?= htmlspecialchars($client ? $client->nome : 'Cliente não encontrado') ?>
                        </h3>
                        <?php if ($client && $client->telefone): ?>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            <i class="fas fa-phone mr-1"></i>
                            <?= htmlspecialchars($client->telefone) ?>
                        </p>
                        <?php endif; ?>
                        <?php if ($client && $client->email): ?>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            <i class="fas fa-envelope mr-1"></i>
                            <?= htmlspecialchars($client->email) ?>
                        </p>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($client): ?>
                <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="<?= Router::url('/clients/' . $client->id) ?>"
                        class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">
                        <i class="fas fa-external-link-alt mr-1"></i>
                        Ver perfil do cliente
                    </a>
                </div>
                <?php endif; ?>
            </div>

            <!-- Status Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mt-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                    Status
                </h3>

                <?php
                $statusConfig = [
                    'agendado' => ['color' => 'yellow', 'icon' => 'fa-clock', 'label' => 'Agendado'],
                    'confirmado' => ['color' => 'green', 'icon' => 'fa-check-circle', 'label' => 'Confirmado'],
                    'realizado' => ['color' => 'purple', 'icon' => 'fa-clipboard-check', 'label' => 'Realizado'],
                    'cancelado' => ['color' => 'red', 'icon' => 'fa-times-circle', 'label' => 'Cancelado']
                ];

                $config = $statusConfig[$appointment->status] ?? ['color' => 'gray', 'icon' => 'fa-question', 'label' => ucfirst($appointment->status)];
                ?>

                <div
                    class="flex items-center justify-center p-4 bg-<?= $config['color'] ?>-50 dark:bg-<?= $config['color'] ?>-900/20 rounded-lg">
                    <i
                        class="fas <?= $config['icon'] ?> text-<?= $config['color'] ?>-600 dark:text-<?= $config['color'] ?>-400 text-2xl mr-3"></i>
                    <span
                        class="text-<?= $config['color'] ?>-800 dark:text-<?= $config['color'] ?>-300 font-semibold text-lg">
                        <?= $config['label'] ?>
                    </span>
                </div>

                <?php if ($appointment->status === 'realizado' && isset($appointment->data_realizacao)): ?>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-2 text-center">
                    Realizado em: <?= date('d/m/Y H:i', strtotime($appointment->data_realizacao)) ?>
                </p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Detalhes do Agendamento -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Informações Principais -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-calendar mr-2 text-blue-600"></i>
                    Informações do Agendamento
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">
                            Data e Hora
                        </label>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-calendar text-blue-600"></i>
                            <span class="text-gray-800 dark:text-gray-200 font-medium">
                                <?= date('d/m/Y', strtotime($appointment->data_agendamento)) ?>
                            </span>
                            <i class="fas fa-clock text-blue-600 ml-2"></i>
                            <span class="text-gray-800 dark:text-gray-200 font-medium">
                                <?= date('H:i', strtotime($appointment->data_agendamento)) ?>
                            </span>
                        </div>

                        <?php
                        $isUpcoming = strtotime($appointment->data_agendamento) > time();
                        $isPast = strtotime($appointment->data_agendamento) < time();
                        $isToday = date('Y-m-d', strtotime($appointment->data_agendamento)) === date('Y-m-d');
                        ?>

                        <?php if ($isToday): ?>
                        <p class="text-sm text-green-600 dark:text-green-400 mt-1 font-medium">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            Hoje
                        </p>
                        <?php elseif ($isUpcoming): ?>
                        <p class="text-sm text-blue-600 dark:text-blue-400 mt-1">
                            <i class="fas fa-clock mr-1"></i>
                            Futuro
                        </p>
                        <?php elseif ($isPast): ?>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            <i class="fas fa-history mr-1"></i>
                            Passado
                        </p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">
                            Tipo de Serviço
                        </label>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-tag text-blue-600"></i>
                            <span class="text-gray-800 dark:text-gray-200 font-medium">
                                <?= htmlspecialchars($appointment->tipo) ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">
                        Criado em
                    </label>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-plus-circle text-blue-600"></i>
                        <span class="text-gray-800 dark:text-gray-200">
                            <?= isset($appointment->created_at) ? date('d/m/Y H:i', strtotime($appointment->created_at)) : 'Data não disponível' ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Observações -->
            <?php if ($appointment->observacoes): ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-sticky-note mr-2 text-blue-600"></i>
                    Observações
                </h3>
                <div class="prose dark:prose-invert max-w-none">
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                        <?= nl2br(htmlspecialchars($appointment->observacoes)) ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Actions disponíveis apenas para agendamentos futuros -->
            <?php if (in_array($appointment->status, ['agendado', 'confirmado']) && $isUpcoming): ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-cogs mr-2 text-blue-600"></i>
                    Ações Disponíveis
                </h3>

                <div class="flex flex-wrap gap-2">
                    <?php if ($appointment->status === 'agendado'): ?>
                    <form method="POST" action="<?= Router::url('/appointments/' . $appointment->id . '/confirm') ?>"
                        class="inline">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200">
                            <i class="fas fa-check mr-2"></i> Confirmar Agendamento
                        </button>
                    </form>
                    <?php endif; ?>

                    <?php if ($appointment->status === 'confirmado'): ?>
                    <form method="POST" action="<?= Router::url('/appointments/' . $appointment->id . '/complete') ?>"
                        class="inline">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                        <button type="submit"
                            class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200">
                            <i class="fas fa-clipboard-check mr-2"></i> Marcar como Realizado
                        </button>
                    </form>
                    <?php endif; ?>

                    <form method="POST" action="<?= Router::url('/appointments/' . $appointment->id . '/cancel') ?>"
                        class="inline" onsubmit="return confirm('Tem certeza que deseja cancelar este agendamento?')">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                        <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200">
                            <i class="fas fa-times mr-2"></i> Cancelar Agendamento
                        </button>
                    </form>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>