<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div class="flex items-center space-x-4">
            <a href="<?= Router::url('/evaluations') ?>"
                class="text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300">
                <i class="fas fa-arrow-left text-lg"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Detalhes da Avaliação</h1>
        </div>
        <div class="flex space-x-2">
            <?php
            // Verificar se já existe treino para esta avaliação
            $existingWorkout = Workout::existsForEvaluation($evaluation->id, $evaluation->usuario_id);
            if (!$existingWorkout):
            ?>
            <a href="<?= Router::url('/workouts/create?evaluation_id=' . $evaluation->id) ?>"
                class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg inline-flex items-center transition-colors duration-200">
                <i class="fas fa-dumbbell mr-2"></i> Criar Treino
            </a>
            <?php else:
                $workoutData = Workout::findByEvaluation($evaluation->id, $evaluation->usuario_id);
            ?>
            <a href="<?= Router::url('/workouts/' . $workoutData['id']) ?>"
                class="bg-purple-600 hover:bg-purple-700 text-white font-medium py-2 px-4 rounded-lg inline-flex items-center transition-colors duration-200">
                <i class="fas fa-dumbbell mr-2"></i> Ver Treino
            </a>
            <?php endif; ?>
            <a href="<?= Router::url('/evaluations/' . $evaluation->id . '/edit') ?>"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg inline-flex items-center transition-colors duration-200">
                <i class="fas fa-edit mr-2"></i> Editar
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Informações do Cliente -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-user mr-2 text-green-600"></i>
                    Informações do Cliente
                </h2>

                <div class="space-y-3">
                    <div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Nome:</span>
                        <p class="text-gray-800 dark:text-gray-200"><?= htmlspecialchars($client->nome) ?></p>
                    </div>

                    <?php if ($client->data_nascimento): ?>
                    <div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Idade:</span>
                        <p class="text-gray-800 dark:text-gray-200"><?= $client->getAge() ?> anos</p>
                    </div>
                    <?php endif; ?>

                    <?php if ($client->sexo): ?>
                    <div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Sexo:</span>
                        <p class="text-gray-800 dark:text-gray-200"><?= ucfirst($client->sexo) ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Dados Básicos -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mt-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-info-circle mr-2 text-green-600"></i>
                    Dados Básicos
                </h3>

                <div class="space-y-3">
                    <div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Data da Avaliação:</span>
                        <p class="text-gray-800 dark:text-gray-200">
                            <?= date('d/m/Y H:i', strtotime($evaluation->data_avaliacao)) ?>
                        </p>
                    </div>

                    <?php if ($evaluation->peso): ?>
                    <div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Peso:</span>
                        <p class="text-gray-800 dark:text-gray-200"><?= number_format($evaluation->peso, 1) ?> kg</p>
                    </div>
                    <?php endif; ?>

                    <?php if ($evaluation->altura): ?>
                    <div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Altura:</span>
                        <p class="text-gray-800 dark:text-gray-200"><?= $evaluation->altura ?> cm</p>
                    </div>
                    <?php endif; ?>

                    <?php if ($evaluation->imc): ?>
                    <div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">IMC:</span>
                        <div class="flex items-center space-x-2">
                            <span class="text-gray-800 dark:text-gray-200 font-medium">
                                <?= number_format($evaluation->imc, 2) ?>
                            </span>
                            <span
                                class="text-xs px-2 py-1 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                                <?= $evaluation->classifyIMC() ?>
                            </span>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Medidas Corporais -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Composição Corporal -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-weight mr-2 text-green-600"></i>
                    Composição Corporal
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <?php if ($evaluation->percentual_gordura): ?>
                    <div class="text-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <p class="text-2xl font-bold text-green-600 dark:text-green-400">
                            <?= number_format($evaluation->percentual_gordura, 1) ?>%
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">% Gordura</p>
                    </div>
                    <?php endif; ?>

                    <?php if ($evaluation->massa_magra): ?>
                    <div class="text-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                            <?= number_format($evaluation->massa_magra, 1) ?> kg
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Massa Magra</p>
                    </div>
                    <?php endif; ?>

                    <?php if ($evaluation->massa_gorda): ?>
                    <div class="text-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <p class="text-2xl font-bold text-red-600 dark:text-red-400">
                            <?= number_format($evaluation->massa_gorda, 1) ?> kg
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Massa Gorda</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Circunferências e Perímetros -->
            <?php
            $medidas = [
                'circunferencia_abdominal' => 'Circunf. Abdominal',
                'circunferencia_quadril' => 'Circunf. Quadril',
                'perimetro_braco' => 'Perímetro Braço',
                'perimetro_antebraco' => 'Perímetro Antebraço',
                'perimetro_coxa' => 'Perímetro Coxa',
                'perimetro_panturrilha' => 'Perímetro Panturrilha'
            ];

            $hasMedidas = false;
            foreach ($medidas as $campo => $nome) {
                if ($evaluation->$campo) {
                    $hasMedidas = true;
                    break;
                }
            }
            ?>

            <?php if ($hasMedidas): ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-ruler mr-2 text-green-600"></i>
                    Medidas Corporais (cm)
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php foreach ($medidas as $campo => $nome): ?>
                    <?php if ($evaluation->$campo): ?>
                    <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <span class="text-gray-600 dark:text-gray-400"><?= $nome ?>:</span>
                        <span class="font-medium text-gray-800 dark:text-gray-200">
                            <?= number_format($evaluation->$campo, 1) ?> cm
                        </span>
                    </div>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <!-- RCQ (Relação Cintura-Quadril) -->
                <?php if ($evaluation->rcq): ?>
                <div class="mt-4 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-blue-800 dark:text-blue-300">RCQ (Relação
                            Cintura-Quadril):</span>
                        <div class="text-right">
                            <span
                                class="text-lg font-bold text-blue-800 dark:text-blue-300"><?= number_format($evaluation->rcq, 2) ?></span>
                            <span class="block text-xs text-blue-600 dark:text-blue-400">
                                <?= $evaluation->classifyRCQ($client->sexo ?? null) ?>
                            </span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Dados Vitais e Físicos -->
            <?php if ($evaluation->pressao_arterial || $evaluation->frequencia_cardiaca || $evaluation->massa_muscular): ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-heartbeat mr-2 text-red-600"></i>
                    Dados Vitais e Físicos
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php if ($evaluation->pressao_arterial): ?>
                    <div class="text-center p-4 bg-red-50 dark:bg-red-900/20 rounded-lg">
                        <p class="text-lg font-bold text-red-600 dark:text-red-400">
                            <?= htmlspecialchars($evaluation->pressao_arterial) ?>
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Pressão Arterial</p>
                    </div>
                    <?php endif; ?>

                    <?php if ($evaluation->frequencia_cardiaca): ?>
                    <div class="text-center p-4 bg-pink-50 dark:bg-pink-900/20 rounded-lg">
                        <p class="text-lg font-bold text-pink-600 dark:text-pink-400">
                            <?= $evaluation->frequencia_cardiaca ?> bpm
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Frequência Cardíaca</p>
                    </div>
                    <?php endif; ?>

                    <?php if ($evaluation->massa_muscular): ?>
                    <div class="text-center p-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg">
                        <p class="text-lg font-bold text-purple-600 dark:text-purple-400">
                            <?= number_format($evaluation->massa_muscular, 1) ?> kg
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Massa Muscular</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Testes Físicos -->
            <?php if ($evaluation->flexibilidade || $evaluation->resistencia || $evaluation->forca): ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-dumbbell mr-2 text-orange-600"></i>
                    Testes de Capacidade Física
                </h3>

                <div class="space-y-4">
                    <?php if ($evaluation->flexibilidade): ?>
                    <div class="p-4 bg-orange-50 dark:bg-orange-900/20 rounded-lg">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-expand-arrows-alt text-orange-600 dark:text-orange-400 mr-2"></i>
                            <h4 class="font-medium text-orange-800 dark:text-orange-300">Flexibilidade</h4>
                        </div>
                        <p class="text-gray-700 dark:text-gray-300">
                            <?= nl2br(htmlspecialchars($evaluation->flexibilidade)) ?></p>
                    </div>
                    <?php endif; ?>

                    <?php if ($evaluation->resistencia): ?>
                    <div class="p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-running text-yellow-600 dark:text-yellow-400 mr-2"></i>
                            <h4 class="font-medium text-yellow-800 dark:text-yellow-300">Resistência</h4>
                        </div>
                        <p class="text-gray-700 dark:text-gray-300">
                            <?= nl2br(htmlspecialchars($evaluation->resistencia)) ?></p>
                    </div>
                    <?php endif; ?>

                    <?php if ($evaluation->forca): ?>
                    <div class="p-4 bg-indigo-50 dark:bg-indigo-900/20 rounded-lg">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-fist-raised text-indigo-600 dark:text-indigo-400 mr-2"></i>
                            <h4 class="font-medium text-indigo-800 dark:text-indigo-300">Força</h4>
                        </div>
                        <p class="text-gray-700 dark:text-gray-300"><?= nl2br(htmlspecialchars($evaluation->forca)) ?>
                        </p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Comparação com Avaliação Anterior -->
            <?php if ($previous_evaluation): ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-chart-line mr-2 text-green-600"></i>
                    Comparação com Avaliação Anterior
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <?php if ($evaluation->peso && $previous_evaluation->peso): ?>
                    <?php
                            $pesoDiff = $evaluation->peso - $previous_evaluation->peso;
                            $pesoClass = $pesoDiff > 0 ? 'text-red-600' : ($pesoDiff < 0 ? 'text-green-600' : 'text-gray-600');
                            $pesoIcon = $pesoDiff > 0 ? 'fa-arrow-up' : ($pesoDiff < 0 ? 'fa-arrow-down' : 'fa-minus');
                            ?>
                    <div class="text-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <p class="text-lg font-bold <?= $pesoClass ?>">
                            <i class="fas <?= $pesoIcon ?> mr-1"></i>
                            <?= number_format(abs($pesoDiff), 1) ?> kg
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Peso</p>
                    </div>
                    <?php endif; ?>

                    <?php if ($evaluation->imc && $previous_evaluation->imc): ?>
                    <?php
                            $imcDiff = $evaluation->imc - $previous_evaluation->imc;
                            $imcClass = $imcDiff > 0 ? 'text-red-600' : ($imcDiff < 0 ? 'text-green-600' : 'text-gray-600');
                            $imcIcon = $imcDiff > 0 ? 'fa-arrow-up' : ($imcDiff < 0 ? 'fa-arrow-down' : 'fa-minus');
                            ?>
                    <div class="text-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <p class="text-lg font-bold <?= $imcClass ?>">
                            <i class="fas <?= $imcIcon ?> mr-1"></i>
                            <?= number_format(abs($imcDiff), 2) ?>
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">IMC</p>
                    </div>
                    <?php endif; ?>

                    <?php if ($evaluation->percentual_gordura && $previous_evaluation->percentual_gordura): ?>
                    <?php
                            $gorduraDiff = $evaluation->percentual_gordura - $previous_evaluation->percentual_gordura;
                            $gorduraClass = $gorduraDiff > 0 ? 'text-red-600' : ($gorduraDiff < 0 ? 'text-green-600' : 'text-gray-600');
                            $gorduraIcon = $gorduraDiff > 0 ? 'fa-arrow-up' : ($gorduraDiff < 0 ? 'fa-arrow-down' : 'fa-minus');
                            ?>
                    <div class="text-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <p class="text-lg font-bold <?= $gorduraClass ?>">
                            <i class="fas <?= $gorduraIcon ?> mr-1"></i>
                            <?= number_format(abs($gorduraDiff), 1) ?>%
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">% Gordura</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Fotos da Avaliação -->
            <?php if ($evaluation->foto_frontal || $evaluation->foto_lateral || $evaluation->foto_posterior): ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-camera mr-2 text-blue-600"></i>
                    Fotos da Avaliação
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php if ($evaluation->foto_frontal): ?>
                    <div class="space-y-2">
                        <h4 class="text-sm font-medium text-gray-600 dark:text-gray-400 text-center">Foto Frontal</h4>
                        <div class="relative group cursor-pointer"
                            onclick="openImageModal('<?= $imageUrl($evaluation->foto_frontal) ?>', 'Foto Frontal')">
                            <img src="<?= $imageUrl($evaluation->foto_frontal) ?>" alt="Foto Frontal"
                                alt="Foto Frontal"
                                class="w-full h-48 object-cover rounded-lg shadow-md transition-all duration-200 group-hover:shadow-lg">
                            <div
                                class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-200 rounded-lg flex items-center justify-center">
                                <i
                                    class="fas fa-expand text-white opacity-0 group-hover:opacity-100 transition-opacity duration-200"></i>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($evaluation->foto_lateral): ?>
                    <div class="space-y-2">
                        <h4 class="text-sm font-medium text-gray-600 dark:text-gray-400 text-center">Foto Lateral</h4>
                        <div class="relative group cursor-pointer"
                            onclick="openImageModal('<?= $imageUrl($evaluation->foto_lateral) ?>', 'Foto Lateral')">
                            <img src="<?= $imageUrl($evaluation->foto_lateral) ?>" alt="Foto Lateral"
                                alt="Foto Lateral"
                                class="w-full h-48 object-cover rounded-lg shadow-md transition-all duration-200 group-hover:shadow-lg">
                            <div
                                class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-200 rounded-lg flex items-center justify-center">
                                <i
                                    class="fas fa-expand text-white opacity-0 group-hover:opacity-100 transition-opacity duration-200"></i>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($evaluation->foto_posterior): ?>
                    <div class="space-y-2">
                        <h4 class="text-sm font-medium text-gray-600 dark:text-gray-400 text-center">Foto Posterior</h4>
                        <div class="relative group cursor-pointer"
                            onclick="openImageModal('<?= $imageUrl($evaluation->foto_posterior) ?>', 'Foto Posterior')">
                            <img src="<?= $imageUrl($evaluation->foto_posterior) ?>" alt="Foto Posterior"
                                alt="Foto Posterior"
                                class="w-full h-48 object-cover rounded-lg shadow-md transition-all duration-200 group-hover:shadow-lg">
                            <div
                                class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-200 rounded-lg flex items-center justify-center">
                                <i
                                    class="fas fa-expand text-white opacity-0 group-hover:opacity-100 transition-opacity duration-200"></i>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Anamnese Completa -->
            <?php if ($evaluation->anamnese_completa): ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-file-medical mr-2 text-teal-600"></i>
                    Anamnese Completa
                </h3>
                <div class="prose dark:prose-invert max-w-none bg-teal-50 dark:bg-teal-900/20 p-4 rounded-lg">
                    <?= nl2br(htmlspecialchars($evaluation->anamnese_completa)) ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Questionários de Saúde -->
            <?php if ($evaluation->parq || $evaluation->aha): ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-clipboard-check mr-2 text-purple-600"></i>
                    Questionários de Saúde
                </h3>

                <div class="space-y-4">
                    <?php if ($evaluation->parq): ?>
                    <div class="p-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg">
                        <h4 class="font-medium text-purple-800 dark:text-purple-300 mb-2">
                            <i class="fas fa-question-circle mr-2"></i>
                            PAR-Q (Questionário de Prontidão para Atividade Física)
                        </h4>
                        <div class="text-gray-700 dark:text-gray-300"><?= nl2br(htmlspecialchars($evaluation->parq)) ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($evaluation->aha): ?>
                    <div class="p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                        <h4 class="font-medium text-blue-800 dark:text-blue-300 mb-2">
                            <i class="fas fa-heart mr-2"></i>
                            AHA (American Heart Association)
                        </h4>
                        <div class="text-gray-700 dark:text-gray-300"><?= nl2br(htmlspecialchars($evaluation->aha)) ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Treino Sugerido -->
            <?php if ($evaluation->treino_sugerido): ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-dumbbell mr-2 text-orange-600"></i>
                    Treino Sugerido
                </h3>
                <div class="prose dark:prose-invert max-w-none bg-orange-50 dark:bg-orange-900/20 p-4 rounded-lg">
                    <?= nl2br(htmlspecialchars($evaluation->treino_sugerido)) ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Observações -->
            <?php if ($evaluation->observacoes): ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-sticky-note mr-2 text-green-600"></i>
                    Observações
                </h3>
                <div class="prose dark:prose-invert max-w-none">
                    <?= nl2br(htmlspecialchars($evaluation->observacoes)) ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Alertas de Saúde -->
            <?php
            $alerts = $evaluation->getHealthAlerts($client->sexo ?? null);
            if (!empty($alerts)):
            ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-exclamation-triangle mr-2 text-yellow-600"></i>
                    Alertas de Saúde
                </h3>

                <div class="space-y-3">
                    <?php foreach ($alerts as $alert): ?>
                    <div
                        class="p-4 rounded-lg <?= $alert['type'] === 'danger' ? 'bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800' : 'bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800' ?>">
                        <div class="flex items-start">
                            <i
                                class="fas fa-exclamation-triangle <?= $alert['type'] === 'danger' ? 'text-red-600 dark:text-red-400' : 'text-yellow-600 dark:text-yellow-400' ?> mt-1 mr-3"></i>
                            <p
                                class="<?= $alert['type'] === 'danger' ? 'text-red-800 dark:text-red-300' : 'text-yellow-800 dark:text-yellow-300' ?> text-sm">
                                <?= htmlspecialchars($alert['message']) ?>
                            </p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal para visualização de imagens -->
<div id="imageModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-75 flex items-center justify-center p-4">
    <div class="relative max-w-4xl max-h-full">
        <button onclick="closeImageModal()"
            class="absolute -top-4 -right-4 bg-white dark:bg-gray-800 rounded-full p-2 text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-gray-100 shadow-lg z-10">
            <i class="fas fa-times"></i>
        </button>
        <img id="modalImage" src="" alt="" class="max-w-full max-h-full object-contain rounded-lg shadow-2xl">
        <div class="absolute bottom-0 left-0 right-0 bg-black bg-opacity-50 text-white p-4 rounded-b-lg">
            <p id="modalTitle" class="text-center font-medium"></p>
        </div>
    </div>
</div>

<script>
function openImageModal(src, title) {
    const modal = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    const modalTitle = document.getElementById('modalTitle');

    modalImage.src = src;
    modalTitle.textContent = title;
    modal.classList.remove('hidden');

    // Fechar com ESC
    document.addEventListener('keydown', handleEscapeKey);
}

function closeImageModal() {
    const modal = document.getElementById('imageModal');
    modal.classList.add('hidden');

    // Remover listener do ESC
    document.removeEventListener('keydown', handleEscapeKey);
}

function handleEscapeKey(event) {
    if (event.key === 'Escape') {
        closeImageModal();
    }
}

// Fechar modal clicando no fundo
document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeImageModal();
    }
});
</script>