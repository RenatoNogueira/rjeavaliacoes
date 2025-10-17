<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Cabeçalho -->
        <div class="flex items-center space-x-4 mb-6">
            <a href="<?= Router::url('/clients/' . $client->id) ?>"
                class="text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200">
                <i class="fas fa-arrow-left text-lg"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">
                <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                Confirmar Exclusão
            </h1>
        </div>

        <!-- Card principal -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden border-l-4 border-red-500">
            <!-- Alerta de atenção -->
            <div class="bg-yellow-50 dark:bg-yellow-900/20 border-b border-yellow-200 dark:border-yellow-800 px-6 py-4">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle text-yellow-600 dark:text-yellow-400 mr-3"></i>
                    <div>
                        <p class="font-semibold text-yellow-800 dark:text-yellow-300">Atenção!</p>
                        <p class="text-sm text-yellow-700 dark:text-yellow-400">Esta ação não pode ser desfeita.</p>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div class="flex flex-col md:flex-row gap-6">
                    <!-- Foto do cliente -->
                    <div class="flex-shrink-0">
                        <?php if ($client->foto): ?>
                            <img src="/DRM/public/uploads/<?= htmlspecialchars($client->foto) ?>"
                                alt="Foto de <?= htmlspecialchars($client->nome) ?>"
                                class="h-24 w-24 rounded-full object-cover border-4 border-red-200 dark:border-red-800">
                        <?php else: ?>
                            <div
                                class="h-24 w-24 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center border-4 border-red-200 dark:border-red-800">
                                <i class="fas fa-user text-2xl text-gray-400 dark:text-gray-500"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Informações do cliente -->
                    <div class="flex-1">
                        <h2 class="text-2xl font-bold text-red-600 dark:text-red-400 mb-4">
                            Tem certeza que deseja excluir o cliente
                            <span
                                class="text-gray-800 dark:text-gray-100"><?= htmlspecialchars($client->nome) ?></span>?
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Email:</p>
                                <p class="text-gray-800 dark:text-gray-200">
                                    <?= htmlspecialchars($client->email ?: 'Não informado') ?></p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Telefone:</p>
                                <p class="text-gray-800 dark:text-gray-200">
                                    <?= htmlspecialchars($client->telefone ?: 'Não informado') ?></p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cadastrado em:</p>
                                <p class="text-gray-800 dark:text-gray-200">
                                    <?= date('d/m/Y H:i', strtotime($client->created_at)) ?></p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">ID:</p>
                                <p class="text-gray-800 dark:text-gray-200">#<?= $client->id ?></p>
                            </div>
                        </div>

                        <!-- Informações sobre o que será excluído -->
                        <div
                            class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                            <h3 class="font-semibold text-blue-800 dark:text-blue-300 mb-3">
                                <i class="fas fa-info-circle mr-2"></i>
                                O que será excluído:
                            </h3>
                            <ul class="text-sm text-blue-700 dark:text-blue-300 space-y-1">
                                <li class="flex items-center"><i class="fas fa-check-circle mr-2 text-blue-500"></i>
                                    Dados pessoais do cliente</li>
                                <li class="flex items-center"><i class="fas fa-check-circle mr-2 text-blue-500"></i>
                                    Todas as avaliações físicas relacionadas</li>
                                <li class="flex items-center"><i class="fas fa-check-circle mr-2 text-blue-500"></i>
                                    Todos os agendamentos relacionados</li>
                                <li class="flex items-center"><i class="fas fa-check-circle mr-2 text-blue-500"></i>
                                    Todos os treinos relacionados</li>
                                <li class="flex items-center"><i class="fas fa-check-circle mr-2 text-blue-500"></i>
                                    Foto do perfil (se houver)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botões de ação -->
            <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 flex flex-col sm:flex-row gap-3 sm:justify-between">
                <div class="flex flex-col sm:flex-row gap-3">
                    <form method="POST" class="inline">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        <button type="submit"
                            class="w-full sm:w-auto bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg inline-flex items-center justify-center transition-colors duration-200"
                            onclick="return confirm('CONFIRMAÇÃO FINAL:\n\nTem certeza absoluta que deseja excluir o cliente <?= addslashes($client->nome) ?>?\n\nEsta ação é IRREVERSÍVEL e excluirá TODOS os dados relacionados.')">
                            <i class="fas fa-trash-alt mr-2"></i>
                            Sim, Excluir Cliente
                        </button>
                    </form>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="<?= Router::url('/clients/' . $client->id) ?>"
                        class="w-full sm:w-auto bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded-lg inline-flex items-center justify-center transition-colors duration-200">
                        <i class="fas fa-eye mr-2"></i>
                        Ver Cliente
                    </a>
                    <a href="<?= Router::url('/clients') ?>"
                        class="w-full sm:w-auto bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:hover:bg-gray-500 text-gray-800 dark:text-gray-200 font-medium py-2 px-4 rounded-lg inline-flex items-center justify-center transition-colors duration-200">
                        <i class="fas fa-list mr-2"></i>
                        Voltar à Lista
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>