<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center">
                <a href="<?= Router::url('/clients') ?>"
                    class="text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200 mr-4">
                    <i class="fas fa-arrow-left mr-2"></i> Voltar
                </a>
                <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">
                    <?= htmlspecialchars($client->nome) ?>
                </h1>
            </div>

            <div class="flex space-x-2">
                <a href="<?= Router::url('/clients/' . $client->id . '/edit') ?>"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium inline-flex items-center transition-colors duration-200">
                    <i class="fas fa-edit mr-2"></i> Editar
                </a>
                <a href="<?= Router::url('/evaluations/create?client_id=' . $client->id) ?>"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium inline-flex items-center transition-colors duration-200">
                    <i class="fas fa-clipboard-list mr-2"></i> Nova Avaliação
                </a>
                <button type="button"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium inline-flex items-center transition-colors duration-200 border-0"
                    data-delete-client="<?= $client->id ?>" data-client-name="<?= htmlspecialchars($client->nome) ?>"
                    data-client-email="<?= htmlspecialchars($client->email ?? '') ?>"
                    data-client-phone="<?= htmlspecialchars($client->telefone ?? '') ?>"
                    data-client-photo="<?= htmlspecialchars($client->foto ?? '') ?>"
                    onclick="if(!window.ClientDeleteModal) { if(confirm('Tem certeza que deseja excluir <?= addslashes($client->nome) ?>?\\n\\nEsta ação não pode ser desfeita e removerá:\\n- Todos os dados do cliente\\n- Todas as avaliações relacionadas\\n- Todos os agendamentos relacionados\\n- Todos os treinos relacionados')) { window.location.href='<?= Router::url('/clients/' . $client->id . '/delete') ?>'; } }">
                    <i class="fas fa-trash-alt mr-2"></i> Excluir
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Informações Pessoais -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 space-y-6">
                    <!-- Foto e dados básicos -->
                    <div class="text-center">
                        <?php if ($client->foto): ?>
                            <img src="../public/uploads/<?= $client->foto ?>" alt="Foto do Cliente"
                                alt="Foto de <?= htmlspecialchars($client->nome) ?>"
                                class="w-32 h-32 mx-auto rounded-full object-cover border-4 border-gray-200 dark:border-gray-600">
                        <?php else: ?>
                            <div
                                class="w-32 h-32 mx-auto rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center border-4 border-gray-300 dark:border-gray-600">
                                <i class="fas fa-user text-4xl text-gray-400 dark:text-gray-500"></i>
                            </div>
                        <?php endif; ?>

                        <h2 class="mt-4 text-xl font-bold text-gray-800 dark:text-gray-100">
                            <?= htmlspecialchars($client->nome) ?>
                        </h2>


                        <?php
                        $idade = '';
                        if (!empty($client->data_nascimento)) {
                            $dataNasc = new DateTime($client->data_nascimento);
                            $hoje = new DateTime();
                            $idade = $hoje->diff($dataNasc)->y;
                        }
                        ?>

                        <div class="flex justify-center space-x-4 mt-2 text-sm text-gray-600 dark:text-gray-400">
                            <?php if ($idade): ?>
                                <span class="flex items-center">
                                    <i class="fas fa-birthday-cake mr-1"></i> <?= $idade ?> anos
                                </span>
                            <?php endif; ?>

                            <?php if ($client->sexo): ?>
                                <span class="flex items-center">
                                    <i
                                        class="fas fa-<?= $client->sexo == 'feminino' ? 'venus' : ($client->sexo == 'masculino' ? 'mars' : 'genderless') ?> mr-1"></i>
                                    <?= ucfirst($client->sexo) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Informações de contato -->
                    <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                        <h3 class="text-lg font-medium text-gray-800 dark:text-gray-200 mb-4">
                            <i class="fas fa-address-card mr-2 text-blue-600"></i> Contatos
                        </h3>
                        <div class="space-y-3">
                            <div class="flex items-center text-sm">
                                <i class="fas fa-envelope w-5 text-gray-400 mr-3"></i>
                                <a href="mailto:<?= htmlspecialchars($client->email) ?>"
                                    class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                                    <?= htmlspecialchars($client->email) ?>
                                </a>
                            </div>
                            <div class="flex items-center text-sm">
                                <i class="fas fa-phone w-5 text-gray-400 mr-3"></i>
                                <a href="tel:<?= htmlspecialchars($client->telefone) ?>"
                                    class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                                    <?= htmlspecialchars($client->telefone) ?>
                                </a>
                            </div>
                            <div class="flex items-start text-sm">
                                <i class="fas fa-map-marker-alt w-5 text-gray-400 mr-3 mt-0.5"></i>
                                <div class="text-gray-700 dark:text-gray-300">
                                    <?= htmlspecialchars($client->endereco ?: '') ?>
                                    <br><?= htmlspecialchars($client->cidade ?: '') ?>
                                    <br>CEP: <?= htmlspecialchars($client->cep ?: '') ?>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Dados Profissionais -->
                    <?php if (!empty($client->profissao) || !empty($client->estado_civil)): ?>
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                            <h3 class="text-lg font-medium text-gray-800 dark:text-gray-200 mb-4">
                                <i class="fas fa-briefcase mr-2 text-yellow-600"></i> Dados Profissionais
                            </h3>

                            <div class="space-y-3">
                                <?php if (!empty($client->profissao)): ?>
                                    <div class="flex items-center text-sm">
                                        <i class="fas fa-briefcase w-5 text-gray-400 mr-3"></i>
                                        <span class="text-gray-700 dark:text-gray-300">
                                            <?= htmlspecialchars($client->profissao) ?>
                                        </span>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($client->estado_civil)): ?>
                                    <div class="flex items-center text-sm">
                                        <i class="fas fa-heart w-5 text-gray-400 mr-3"></i>
                                        <span class="text-gray-700 dark:text-gray-300">
                                            <?= htmlspecialchars(ucfirst(str_replace('_', ' ', $client->estado_civil))) ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Dados Físicos -->
                    <?php if (!empty($client->altura) || !empty($client->peso_inicial)): ?>
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                            <h3 class="text-lg font-medium text-gray-800 dark:text-gray-200 mb-4">
                                <i class="fas fa-dumbbell mr-2 text-orange-600"></i> Dados Físicos
                            </h3>

                            <div class="grid grid-cols-2 gap-4">
                                <?php if (!empty($client->altura)): ?>
                                    <div class="text-center bg-orange-50 dark:bg-orange-900/20 rounded-lg p-3">
                                        <div class="text-2xl font-bold text-orange-600 mb-1">
                                            <?= number_format($client->altura, 2) ?>m
                                        </div>
                                        <div class="text-xs text-gray-600 dark:text-gray-400">Altura</div>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($client->peso_inicial)): ?>
                                    <div class="text-center bg-orange-50 dark:bg-orange-900/20 rounded-lg p-3">
                                        <div class="text-2xl font-bold text-orange-600 mb-1">
                                            <?= number_format($client->peso_inicial, 1) ?>kg
                                        </div>
                                        <div class="text-xs text-gray-600 dark:text-gray-400">Peso Inicial</div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($client->altura) && !empty($client->peso_inicial)): ?>
                                <?php
                                $imc = $client->peso_inicial / ($client->altura * $client->altura);
                                $imcClass = 'text-green-600';
                                $imcStatus = 'Normal';
                                if ($imc < 18.5) {
                                    $imcClass = 'text-blue-600';
                                    $imcStatus = 'Abaixo do peso';
                                } elseif ($imc >= 25 && $imc < 30) {
                                    $imcClass = 'text-yellow-600';
                                    $imcStatus = 'Sobrepeso';
                                } elseif ($imc >= 30) {
                                    $imcClass = 'text-red-600';
                                    $imcStatus = 'Obesidade';
                                }
                                ?>
                                <div class="mt-4 text-center bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                    <div class="text-2xl font-bold <?= $imcClass ?> mb-1">
                                        <?= number_format($imc, 1) ?>
                                    </div>
                                    <div class="text-xs text-gray-600 dark:text-gray-400">IMC - <?= $imcStatus ?></div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Objetivo -->
                    <?php if (!empty($client->objetivo)): ?>
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                            <h3 class="text-lg font-medium text-gray-800 dark:text-gray-200 mb-4">
                                <i class="fas fa-bullseye mr-2 text-green-600"></i> Objetivo
                            </h3>

                            <div
                                class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                                <p class="text-sm text-green-800 dark:text-green-200">
                                    <?= nl2br(htmlspecialchars($client->objetivo)) ?>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Observações gerais -->
                    <?php if (!empty($client->observacoes)): ?>
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                            <h3 class="text-lg font-medium text-gray-800 dark:text-gray-200 mb-4">
                                <i class="fas fa-sticky-note mr-2 text-blue-600"></i> Observações Gerais
                            </h3>

                            <div
                                class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                                <p class="text-sm text-blue-800 dark:text-blue-200">
                                    <?= nl2br(htmlspecialchars($client->observacoes)) ?>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Observações médicas -->
                    <?php if (!empty($client->observacoes_medicas)): ?>
                        <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                            <h3 class="text-lg font-medium text-gray-800 dark:text-gray-200 mb-4">
                                <i class="fas fa-heartbeat mr-2 text-red-600"></i> Informações Médicas
                            </h3>

                            <div
                                class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                                <p class="text-sm text-red-800 dark:text-red-200">
                                    <?= nl2br(htmlspecialchars($client->observacoes_medicas)) ?>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Conteúdo principal -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Estatísticas rápidas -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 text-center">
                        <div class="text-3xl font-bold text-blue-600 mb-2">
                            <?= count($evaluations ?? []) ?>
                        </div>
                        <div class="text-sm text-gray-600 dark:text-gray-400">Avaliações</div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 text-center">
                        <div class="text-3xl font-bold text-green-600 mb-2">
                            <?= count($appointments ?? []) ?>
                        </div>
                        <div class="text-sm text-gray-600 dark:text-gray-400">Agendamentos</div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 text-center">
                        <div class="text-3xl font-bold text-purple-600 mb-2">
                            <?= count($goals ?? []) ?>
                        </div>
                        <div class="text-sm text-gray-600 dark:text-gray-400">Metas</div>
                    </div>
                </div>

                <!-- Avaliações recentes -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-medium text-gray-800 dark:text-gray-200">
                                <i class="fas fa-clipboard-list mr-2 text-green-600"></i> Avaliações Recentes
                            </h3>
                            <a href="<?= Router::url('/evaluations/create?client_id=' . $client->id) ?>"
                                class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">
                                <i class="fas fa-plus mr-1"></i> Nova Avaliação
                            </a>
                        </div>
                    </div>

                    <div class="p-6">
                        <?php if (!empty($evaluations)): ?>
                            <div class="space-y-4">
                                <?php foreach (array_slice($evaluations, 0, 5) as $evaluation): ?>
                                    <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                        <div>
                                            <div class="font-medium text-gray-800 dark:text-gray-200">
                                                Avaliação #{<?= $evaluation->id ?>}
                                            </div>
                                            <div class="text-sm text-gray-600 dark:text-gray-400">
                                                <?= date('d/m/Y H:i', strtotime($evaluation->data_avaliacao)) ?>
                                            </div>
                                        </div>
                                        <div class="flex space-x-2">
                                            <a href="<?= Router::url('/evaluations/' . $evaluation->id) ?>"
                                                class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm">
                                                Ver detalhes
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <?php if (count($evaluations) > 5): ?>
                                <div class="mt-4 text-center">
                                    <a href="<?= Router::url('/evaluations?client_id=' . $client->id) ?>"
                                        class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">
                                        Ver todas as avaliações (<?= count($evaluations) ?>)
                                    </a>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="text-center py-8">
                                <i class="fas fa-clipboard-list text-4xl text-gray-400 dark:text-gray-500 mb-4"></i>
                                <p class="text-gray-600 dark:text-gray-400 mb-4">Nenhuma avaliação encontrada</p>
                                <a href="<?= Router::url('/evaluations/create?client_id=' . $client->id) ?>"
                                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                                    <i class="fas fa-plus mr-2"></i> Primeira Avaliação
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Próximos agendamentos -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-medium text-gray-800 dark:text-gray-200">
                                <i class="fas fa-calendar mr-2 text-blue-600"></i> Próximos Agendamentos
                            </h3>
                            <a href="<?= Router::url('/appointments/create?client_id=' . $client->id) ?>"
                                class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">
                                <i class="fas fa-plus mr-1"></i> Novo Agendamento
                            </a>
                        </div>
                    </div>

                    <div class="p-6">
                        <?php if (!empty($upcomingAppointments)): ?>
                            <div class="space-y-4">
                                <?php foreach ($upcomingAppointments as $appointment): ?>
                                    <div
                                        class="flex items-center justify-between p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 mr-4">
                                                <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-calendar text-white"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-800 dark:text-gray-200">
                                                    <?= date('d/m/Y', strtotime($appointment->data_agendamento)) ?>
                                                </div>
                                                <div class="text-sm text-gray-600 dark:text-gray-400">
                                                    <?= date('H:i', strtotime($appointment->data_agendamento)) ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex space-x-2">
                                            <a href="<?= Router::url('/appointments/' . $appointment->id) ?>"
                                                class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm">
                                                Ver detalhes
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-8">
                                <i class="fas fa-calendar text-4xl text-gray-400 dark:text-gray-500 mb-4"></i>
                                <p class="text-gray-600 dark:text-gray-400 mb-4">Nenhum agendamento futuro</p>
                                <a href="<?= Router::url('/appointments/create?client_id=' . $client->id) ?>"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                                    <i class="fas fa-plus mr-2"></i> Agendar Consulta
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Estilos para modal de exclusão (JavaScript carregado globalmente) -->
<link rel="stylesheet" href="<?= Router::url('/public/css/modal-delete.css') ?>">