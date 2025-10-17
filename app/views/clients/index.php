<!-- Token CSRF para o modal de exclusão -->
<input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>" id="csrf-token">
<meta name="csrf-token" content="<?= $csrf_token ?? '' ?>">

<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Clientes Cadastrados</h1>
        <a href="<?= Router::url('/clients/create') ?>"
            class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-600 dark:hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg inline-flex items-center transition-colors duration-200">
            <i class="fas fa-plus mr-2"></i> Novo Cliente
        </a>
    </div>

    <!-- Card de busca e filtros -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6 dark:bg-gray-800 transition-colors duration-200">
        <form method="GET" class="flex flex-col md:flex-row gap-3">
            <div class="flex-grow relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400"></i>
                </div>
                <input type="text" name="search" value="<?= htmlspecialchars($search ?? '') ?>"
                    placeholder="Buscar por nome, email ou telefone..."
                    class="pl-10 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                Buscar
            </button>
            <?php if (!empty($search)): ?>
                <a href="<?= Router::url('/clients') ?>"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg font-medium transition-colors duration-200 dark:bg-gray-600 dark:hover:bg-gray-500 dark:text-white inline-flex items-center">
                    <i class="fas fa-times mr-1"></i> Limpar
                </a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (empty($clients)): ?>
        <!-- Estado vazio -->
        <div class="bg-white rounded-lg shadow-md p-8 text-center dark:bg-gray-800 transition-colors duration-200">
            <div class="mx-auto w-24 h-24 mb-4 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                <i class="fas fa-users text-4xl text-gray-400 dark:text-gray-500"></i>
            </div>
            <h3 class="text-xl font-medium text-gray-700 mb-2 dark:text-gray-300">
                <?= empty($search) ? 'Nenhum cliente cadastrado' : 'Nenhum cliente encontrado' ?>
            </h3>
            <p class="text-gray-500 dark:text-gray-400 mb-6">
                <?= empty($search) ? 'Comece cadastrando seu primeiro cliente.' : 'Tente ajustar os termos da busca.' ?>
            </p>
            <?php if (empty($search)): ?>
                <a href="<?= Router::url('/clients/create') ?>"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium inline-flex items-center transition-colors duration-200">
                    <i class="fas fa-plus mr-2"></i> Cadastrar Cliente
                </a>
            <?php else: ?>
                <a href="<?= Router::url('/clients') ?>"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded-lg font-medium transition-colors duration-200 dark:bg-gray-600 dark:hover:bg-gray-500 dark:text-white inline-flex items-center">
                    <i class="fas fa-list mr-2"></i> Ver Todos
                </a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <!-- Lista de clientes -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($clients as $client): ?>
                <?php
                $idade = '';
                if (!empty($client->data_nascimento)) {
                    $dataNasc = new DateTime($client->data_nascimento);
                    $hoje = new DateTime();
                    $idade = $hoje->diff($dataNasc)->y;
                }

                // Cor de fundo baseada no sexo
                $cardColorClass = "bg-white dark:bg-gray-800";
                if ($client->sexo == 'masculino') {
                    $cardColorClass = "bg-blue-50 dark:bg-blue-900/20";
                } elseif ($client->sexo == 'feminino') {
                    $cardColorClass = "bg-pink-50 dark:bg-pink-900/20";
                }
                ?>
                <div class="<?= $cardColorClass ?> rounded-lg shadow-md overflow-hidden transition-transform duration-200 hover:shadow-lg"
                    data-client-id="<?= $client->id ?>">
                    <div class="p-6">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <?php if ($client->foto): ?>
                                    <img src="./public/uploads/<?= $client->foto ?>" alt="Foto"
                                        class="h-16 w-16 rounded-full object-cover border-2 border-white shadow">
                                <?php else: ?>
                                    <div
                                        class="h-16 w-16 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center border-2 border-white shadow">
                                        <i class="fas fa-user text-xl text-gray-400 dark:text-gray-500"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                                    <?= htmlspecialchars($client->nome) ?>
                                </h3>
                                <div class="flex items-center mt-1 text-sm text-gray-600 dark:text-gray-400">
                                    <?php if ($idade): ?>
                                        <span class="flex items-center mr-3">
                                            <i class="fas fa-birthday-cake mr-1"></i> <?= $idade ?> anos
                                        </span>
                                    <?php endif; ?>
                                    <span class="flex items-center">
                                        <i
                                            class="fas fa-<?= $client->sexo == 'feminino' ? 'venus' : ($client->sexo == 'masculino' ? 'mars' : 'genderless') ?> mr-1"></i>
                                        <?= ucfirst($client->sexo ?? '--') ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 space-y-2">
                            <?php if (!empty($client->email)): ?>
                                <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                    <i class="fas fa-envelope mr-2 text-gray-400"></i>
                                    <a href="mailto:<?= htmlspecialchars($client->email) ?>"
                                        class="hover:text-blue-600 dark:hover:text-blue-400 truncate">
                                        <?= htmlspecialchars($client->email) ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($client->telefone)): ?>
                                <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                    <i class="fas fa-phone mr-2 text-gray-400"></i>
                                    <a href="tel:<?= htmlspecialchars($client->telefone) ?>"
                                        class="hover:text-blue-600 dark:hover:text-blue-400">
                                        <?= htmlspecialchars($client->telefone) ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mt-6 flex justify-between items-center">
                            <div class="flex space-x-2">
                                <a href="<?= Router::url('/clients/' . $client->id) ?>"
                                    class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium"
                                    title="Ver detalhes">
                                    <i class="fas fa-eye mr-1"></i> Detalhes
                                </a>
                                <a href="<?= Router::url('/clients/' . $client->id . '/edit') ?>"
                                    class="text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300 text-sm font-medium"
                                    title="Editar">
                                    <i class="fas fa-edit mr-1"></i> Editar
                                </a>
                                <button type="button"
                                    class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 text-sm font-medium border-0 bg-transparent p-0"
                                    title="Excluir" data-delete-client="<?= $client->id ?>"
                                    data-client-name="<?= htmlspecialchars($client->nome) ?>"
                                    data-client-email="<?= htmlspecialchars($client->email ?? '') ?>"
                                    data-client-phone="<?= htmlspecialchars($client->telefone ?? '') ?>"
                                    data-client-photo="<?= htmlspecialchars($client->foto ?? '') ?>"
                                    onclick="if(!window.ClientDeleteModal) { if(confirm('Tem certeza que deseja excluir <?= addslashes($client->nome) ?>?\\n\\nEsta ação não pode ser desfeita.')) { window.location.href='<?= Router::url('/clients/' . $client->id . '/delete') ?>'; } }">
                                    <i class="fas fa-trash-alt mr-1"></i> Excluir
                                </button>
                            </div>
                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                ID: <?= $client->id ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Paginação -->
        <?php if ($totalPages > 1): ?>
            <div class="mt-8 flex justify-center">
                <nav class="flex items-center space-x-2">
                    <?php if ($currentPage > 1): ?>
                        <a href="<?= Router::url('/clients?page=' . ($currentPage - 1) . (!empty($search) ? '&search=' . urlencode($search) : '')) ?>"
                            class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-700">
                            Anterior
                        </a>
                    <?php endif; ?>

                    <?php for ($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++): ?>
                        <a href="<?= Router::url('/clients?page=' . $i . (!empty($search) ? '&search=' . urlencode($search) : '')) ?>"
                            class="px-3 py-2 text-sm font-medium <?= $i === $currentPage ? 'text-white bg-blue-600 border-blue-600' : 'text-gray-500 bg-white border-gray-300 hover:bg-gray-50' ?> border rounded-md dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-700">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <a href="<?= Router::url('/clients?page=' . ($currentPage + 1) . (!empty($search) ? '&search=' . urlencode($search) : '')) ?>"
                            class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-700">
                            Próxima
                        </a>
                    <?php endif; ?>
                </nav>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<!-- Estilos para modal de exclusão (JavaScript carregado globalmente) -->
<link rel="stylesheet" href="<?= Router::url('/public/css/modal-delete.css') ?>">
<script src="<?= Router::url('/public/js/client-delete-modal.js') ?>"></script>