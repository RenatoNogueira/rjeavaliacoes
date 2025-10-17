<div class="container mx-auto px-4 py-8">
    <div class="flex items-center space-x-4 mb-6">
        <a href="<?= Router::url('/evaluations') ?>" 
           class="text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300">
            <i class="fas fa-arrow-left text-lg"></i>
        </a>
        <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Nova Avaliação Física</h1>
    </div>

    <div class="max-w-4xl mx-auto">
        <form method="POST" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
            <?php if (!empty($appointment_id)): ?>
            <input type="hidden" name="appointment_id" value="<?= htmlspecialchars($appointment_id) ?>">
            <?php endif; ?>
            
            <!-- Aviso quando vem de agendamento -->
            <?php if (!empty($appointment)): ?>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 dark:bg-blue-900/20 dark:border-blue-800">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle text-blue-600 dark:text-blue-400 mt-0.5"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800 dark:text-blue-300">
                            Avaliação a partir de agendamento
                        </h3>
                        <div class="mt-1 text-sm text-blue-700 dark:text-blue-400">
                            <p>Esta avaliação está sendo criada a partir do agendamento de <?= date('d/m/Y à\s H:i', strtotime($appointment->data_agendamento)) ?>.</p>
                            <p>Após salvar, o agendamento será automaticamente marcado como "Realizado".</p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Informações Básicas -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-info-circle mr-2 text-green-600"></i>
                    Informações Básicas
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="cliente_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Cliente <span class="text-red-500">*</span>
                        </label>
                        <select id="cliente_id" name="cliente_id" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Selecione um cliente</option>
                            <?php foreach ($clients as $client): ?>
                            <option value="<?= $client->id ?>" <?= $client->id == $selected_client_id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($client->nome) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (empty($clients)): ?>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            <i class="fas fa-info-circle mr-1"></i>
                            Nenhum cliente cadastrado. 
                            <a href="<?= Router::url('/clients/create') ?>" class="text-green-600 hover:text-green-800 dark:text-green-400">Cadastre um cliente primeiro</a>.
                        </p>
                        <?php endif; ?>
                    </div>
                    
                    <div>
                        <label for="data_avaliacao" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Data da Avaliação <span class="text-red-500">*</span>
                        </label>
                        <input type="datetime-local" id="data_avaliacao" name="data_avaliacao" 
                               max="<?= date('Y-m-d\TH:i') ?>" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Data e hora em que a avaliação foi realizada
                        </p>
                    </div>
                </div>
            </div>

            <!-- Medidas Básicas -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-weight mr-2 text-green-600"></i>
                    Medidas Básicas
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="peso" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Peso (kg)
                        </label>
                        <input type="text" id="peso" name="peso" 
                               placeholder="Ex: 75,5"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    
                    <div>
                        <label for="altura" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Altura (cm)
                        </label>
                        <input type="text" id="altura" name="altura" 
                               placeholder="Ex: 175"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                </div>
                
                <!-- IMC Calculator Display -->
                <div id="imc-display" class="mt-4 p-4 bg-green-50 dark:bg-green-900/20 rounded-lg hidden">
                    <p class="text-sm text-green-800 dark:text-green-300">
                        <i class="fas fa-calculator mr-2"></i>
                        IMC calculado: <strong id="imc-value">--</strong> - <span id="imc-classification">--</span>
                    </p>
                </div>
            </div>

            <!-- Composição Corporal -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-chart-pie mr-2 text-green-600"></i>
                    Composição Corporal
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="percentual_gordura" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            % Gordura
                        </label>
                        <input type="text" id="percentual_gordura" name="percentual_gordura" 
                               placeholder="Ex: 15,5"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    
                    <div>
                        <label for="massa_magra" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Massa Magra (kg)
                        </label>
                        <input type="text" id="massa_magra" name="massa_magra" 
                               placeholder="Ex: 60,5"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    
                    <div>
                        <label for="massa_gorda" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Massa Gorda (kg)
                        </label>
                        <input type="text" id="massa_gorda" name="massa_gorda" 
                               placeholder="Ex: 12,5"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                </div>
            </div>

            <!-- Medidas Corporais -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-ruler mr-2 text-green-600"></i>
                    Medidas Corporais (cm)
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Circunferências -->
                    <div>
                        <label for="circunferencia_abdominal" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Circunf. Abdominal
                        </label>
                        <input type="text" id="circunferencia_abdominal" name="circunferencia_abdominal" 
                               placeholder="Ex: 85,0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    
                    <div>
                        <label for="circunferencia_quadril" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Circunf. Quadril
                        </label>
                        <input type="text" id="circunferencia_quadril" name="circunferencia_quadril" 
                               placeholder="Ex: 95,0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    
                    <!-- Perímetros -->
                    <div>
                        <label for="perimetro_braco" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Perímetro Braço
                        </label>
                        <input type="text" id="perimetro_braco" name="perimetro_braco" 
                               placeholder="Ex: 35,0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    
                    <div>
                        <label for="perimetro_antebraco" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Perímetro Antebraço
                        </label>
                        <input type="text" id="perimetro_antebraco" name="perimetro_antebraco" 
                               placeholder="Ex: 28,0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    
                    <div>
                        <label for="perimetro_coxa" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Perímetro Coxa
                        </label>
                        <input type="text" id="perimetro_coxa" name="perimetro_coxa" 
                               placeholder="Ex: 55,0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    
                    <div>
                        <label for="perimetro_panturrilha" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Perímetro Panturrilha
                        </label>
                        <input type="text" id="perimetro_panturrilha" name="perimetro_panturrilha" 
                               placeholder="Ex: 37,0"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                </div>
                
                <!-- RCQ Calculator Display -->
                <div id="rcq-display" class="mt-4 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg hidden">
                    <p class="text-sm text-blue-800 dark:text-blue-300">
                        <i class="fas fa-calculator mr-2"></i>
                        RCQ (Relação Cintura-Quadril): <strong id="rcq-value">--</strong> - <span id="rcq-classification">--</span>
                    </p>
                </div>
            </div>
            
            <!-- Dados Vitais e Físicos -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-heartbeat mr-2 text-red-600"></i>
                    Dados Vitais e Físicos
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div>
                        <label for="pressao_arterial" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Pressão Arterial
                        </label>
                        <input type="text" id="pressao_arterial" name="pressao_arterial" 
                               placeholder="Ex: 120/80"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    
                    <div>
                        <label for="frequencia_cardiaca" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Frequência Cardíaca (bpm)
                        </label>
                        <input type="number" id="frequencia_cardiaca" name="frequencia_cardiaca" 
                               placeholder="Ex: 72"
                               min="40" max="200"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    
                    <div>
                        <label for="massa_muscular" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Massa Muscular (kg)
                        </label>
                        <input type="text" id="massa_muscular" name="massa_muscular" 
                               placeholder="Ex: 35,5"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                </div>
            </div>
            
            <!-- Testes de Capacidade Física -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-dumbbell mr-2 text-orange-600"></i>
                    Testes de Capacidade Física
                </h2>
                
                <div class="space-y-6">
                    <div>
                        <label for="flexibilidade" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Flexibilidade
                        </label>
                        <textarea id="flexibilidade" name="flexibilidade" rows="3"
                                  placeholder="Descreva os resultados dos testes de flexibilidade (ex: teste de sentar e alcançar, goniômetro, etc.)..."
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                    </div>
                    
                    <div>
                        <label for="resistencia" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Resistência
                        </label>
                        <textarea id="resistencia" name="resistencia" rows="3"
                                  placeholder="Descreva os resultados dos testes de resistência (ex: teste de Cooper, esteira, bike, etc.)..."
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                    </div>
                    
                    <div>
                        <label for="forca" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Força
                        </label>
                        <textarea id="forca" name="forca" rows="3"
                                  placeholder="Descreva os resultados dos testes de força (ex: 1RM, dinamometria, abd, flexão, etc.)..."
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                    </div>
                </div>
            </div>

            <!-- Fotos da Avaliação -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-camera mr-2 text-blue-600"></i>
                    Fotos da Avaliação
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="foto_frontal" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Foto Frontal
                        </label>
                        <input type="file" id="foto_frontal" name="foto_frontal" accept="image/*"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">JPG, PNG ou GIF - Máx 5MB</p>
                        <div id="preview-frontal" class="hidden mt-2">
                            <img class="w-full h-32 object-cover rounded-lg" alt="Preview Frontal">
                        </div>
                    </div>
                    
                    <div>
                        <label for="foto_lateral" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Foto Lateral
                        </label>
                        <input type="file" id="foto_lateral" name="foto_lateral" accept="image/*"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">JPG, PNG ou GIF - Máx 5MB</p>
                        <div id="preview-lateral" class="hidden mt-2">
                            <img class="w-full h-32 object-cover rounded-lg" alt="Preview Lateral">
                        </div>
                    </div>
                    
                    <div>
                        <label for="foto_posterior" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Foto Posterior
                        </label>
                        <input type="file" id="foto_posterior" name="foto_posterior" accept="image/*"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">JPG, PNG ou GIF - Máx 5MB</p>
                        <div id="preview-posterior" class="hidden mt-2">
                            <img class="w-full h-32 object-cover rounded-lg" alt="Preview Posterior">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Anamnese e Questionários -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-file-medical mr-2 text-teal-600"></i>
                    Anamnese e Questionários
                </h2>
                
                <div class="space-y-6">
                    <div>
                        <label for="anamnese_completa" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Anamnese Completa
                        </label>
                        <textarea id="anamnese_completa" name="anamnese_completa" rows="4"
                                  placeholder="Histórico médico completo do cliente, incluindo doenças prévias, medicações, cirurgias, lesões, hábitos de vida, etc..."
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                    </div>
                    
                    <div>
                        <label for="parq" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            PAR-Q (Questionário de Prontidão para Atividade Física)
                        </label>
                        <textarea id="parq" name="parq" rows="4"
                                  placeholder="Respostas e observações sobre o questionário PAR-Q. Inclua se há restrições ou cuidados especiais necessários..."
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                    </div>
                    
                    <div>
                        <label for="aha" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            AHA (American Heart Association)
                        </label>
                        <textarea id="aha" name="aha" rows="4"
                                  placeholder="Respostas e classificação de risco cardiovascular segundo diretrizes da AHA/ACSM..."
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                    </div>
                </div>
            </div>
            
            <!-- Banco de Exercícios -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-search mr-2 text-green-600"></i>
                    Banco de Exercícios para Recomendações
                </h2>
                
                <!-- Filtros Simplificados -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Categoria</label>
                        <select id="eval-exercise-category" class="w-full px-3 py-2 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Todas</option>
                            <option value="forca">Força</option>
                            <option value="cardio">Cardio</option>
                            <option value="alongamento">Alongamento</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nível</label>
                        <select id="eval-exercise-level" class="w-full px-3 py-2 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Todos</option>
                            <option value="iniciante" selected>Iniciante</option>
                            <option value="intermediario">Intermediário</option>
                            <option value="avancado">Avançado</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Buscar</label>
                        <input type="text" id="eval-exercise-search" placeholder="Nome do exercício..." 
                               class="w-full px-3 py-2 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                </div>
                
                <!-- Lista de Exercícios Compacta -->
                <div id="eval-exercise-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-2 mb-4 max-h-60 overflow-y-auto">
                    <div class="col-span-full text-center py-6 text-gray-500">
                        <i class="fas fa-dumbbell text-3xl mb-2"></i>
                        <p class="text-sm">Use os filtros para encontrar exercícios</p>
                    </div>
                </div>
                
                <!-- Botão para Gerar Sugestão -->
                <div class="flex justify-center">
                    <button type="button" onclick="window.generateRecommendationFromExercises()" 
                            class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 disabled:opacity-50" 
                            id="generate-recommendation-btn" disabled>
                        <i class="fas fa-magic mr-2"></i> Gerar Sugestão de Treino
                    </button>
                </div>
            </div>
            
            <!-- Treino Sugerido -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-clipboard-list mr-2 text-orange-600"></i>
                    Treino Sugerido
                </h2>
                
                <div>
                    <label for="treino_sugerido" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Programa de Treinamento Recomendado
                    </label>
                    <textarea id="treino_sugerido" name="treino_sugerido" rows="6"
                              placeholder="Descreva o programa de treinamento recomendado com base na avaliação: frequencia, intensidade, tipos de exercícios, progresção, etc..."
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                </div>
            </div>
            
            <!-- Observações -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    <i class="fas fa-sticky-note mr-2 text-green-600"></i>
                    Observações Gerais
                </h2>
                
                <div>
                    <label for="observacoes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Anotações Adicionais
                    </label>
                    <textarea id="observacoes" name="observacoes" rows="4"
                              placeholder="Registre observações importantes sobre a avaliação, como condições físicas específicas, objetivos do cliente, restrições médicas, etc..."
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                </div>
            </div>

            <!-- Botões de Ação -->
            <div class="flex justify-end space-x-4">
                <a href="<?= Router::url('/evaluations') ?>"
                   class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700 transition-colors duration-200">
                    Cancelar
                </a>
                <button type="submit"
                        class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors duration-200"
                        <?= empty($clients) ? 'disabled' : '' ?>>
                    <i class="fas fa-save mr-2"></i>
                    Criar Avaliação
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set default date/time to now
    const now = new Date();
    const defaultDateTime = now.toISOString().slice(0, 16);
    document.getElementById('data_avaliacao').value = defaultDateTime;
    
    // Auto-calculate IMC when weight or height changes
    const pesoInput = document.getElementById('peso');
    const alturaInput = document.getElementById('altura');
    const imcDisplay = document.getElementById('imc-display');
    const imcValue = document.getElementById('imc-value');
    const imcClassification = document.getElementById('imc-classification');
    
    function calculateIMC() {
        const peso = parseFloat(pesoInput.value.replace(',', '.'));
        const altura = parseFloat(alturaInput.value);
        
        if (peso && altura) {
            const alturaMetros = altura / 100;
            const imc = peso / (alturaMetros * alturaMetros);
            
            imcValue.textContent = imc.toFixed(2);
            imcClassification.textContent = getIMCClassification(imc);
            imcDisplay.classList.remove('hidden');
        } else {
            imcDisplay.classList.add('hidden');
        }
    }
    
    function getIMCClassification(imc) {
        if (imc < 18.5) return 'Abaixo do peso';
        if (imc < 25) return 'Peso normal';
        if (imc < 30) return 'Sobrepeso';
        if (imc < 35) return 'Obesidade Grau I';
        if (imc < 40) return 'Obesidade Grau II';
        return 'Obesidade Grau III';
    }
    
    pesoInput.addEventListener('input', calculateIMC);
    alturaInput.addEventListener('input', calculateIMC);
    
    // Auto-calculate RCQ when abdominal or quadril changes
    const abdominalInput = document.getElementById('circunferencia_abdominal');
    const quadrilInput = document.getElementById('circunferencia_quadril');
    const rcqDisplay = document.getElementById('rcq-display');
    const rcqValue = document.getElementById('rcq-value');
    const rcqClassification = document.getElementById('rcq-classification');
    
    function calculateRCQ() {
        const abdominal = parseFloat(abdominalInput.value.replace(',', '.'));
        const quadril = parseFloat(quadrilInput.value.replace(',', '.'));
        
        if (abdominal && quadril) {
            const rcq = abdominal / quadril;
            
            rcqValue.textContent = rcq.toFixed(2);
            rcqClassification.textContent = getRCQClassification(rcq);
            rcqDisplay.classList.remove('hidden');
        } else {
            rcqDisplay.classList.add('hidden');
        }
    }
    
    function getRCQClassification(rcq) {
        // Nota: Idealmente seria baseado no sexo do cliente
        // Aqui assumimos valores genéricos
        if (rcq >= 0.95) return 'Risco aumentado (masculino)';
        if (rcq >= 0.80) return 'Risco aumentado (feminino)';
        return 'Risco normal';
    }
    
    if (abdominalInput) abdominalInput.addEventListener('input', calculateRCQ);
    if (quadrilInput) quadrilInput.addEventListener('input', calculateRCQ);
    
    // Format decimal inputs on blur
    const decimalInputs = document.querySelectorAll('input[type="text"]');
    decimalInputs.forEach(input => {
        if (['peso', 'percentual_gordura', 'massa_magra', 'massa_gorda', 'massa_muscular'].includes(input.name) ||
            input.name.startsWith('circunferencia_') || input.name.startsWith('perimetro_')) {
            input.addEventListener('blur', function() {
                let value = this.value.replace(',', '.');
                if (value && !isNaN(parseFloat(value))) {
                    this.value = parseFloat(value).toLocaleString('pt-BR', {
                        minimumFractionDigits: 1,
                        maximumFractionDigits: 1
                    });
                }
            });
        }
        
        // For altura, format as integer
        if (input.name === 'altura') {
            input.addEventListener('blur', function() {
                let value = this.value.replace(',', '.');
                if (value && !isNaN(parseFloat(value))) {
                    this.value = Math.round(parseFloat(value)).toString();
                }
            });
        }
    });
    
    // Preview de imagens
    function setupImagePreview(inputId, previewId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        
        if (input && preview) {
            input.addEventListener('change', function(e) {
                const file = e.target.files[0];
                const img = preview.querySelector('img');
                
                if (file && file.type.startsWith('image/')) {
                    // Verificar tamanho do arquivo (5MB)
                    if (file.size > 5 * 1024 * 1024) {
                        alert('Arquivo muito grande! O tamanho máximo é 5MB.');
                        this.value = '';
                        preview.classList.add('hidden');
                        return;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        img.src = e.target.result;
                        preview.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                } else {
                    preview.classList.add('hidden');
                    if (file) {
                        alert('Por favor, selecione um arquivo de imagem válido (JPG, PNG ou GIF).');
                        this.value = '';
                    }
                }
            });
        }
    }
    
    // Configurar previews das fotos
    setupImagePreview('foto_frontal', 'preview-frontal');
    setupImagePreview('foto_lateral', 'preview-lateral');
    setupImagePreview('foto_posterior', 'preview-posterior');
    
    // Auto-select client if coming from client page
    const urlParams = new URLSearchParams(window.location.search);
    const clientId = urlParams.get('client_id');
    if (clientId) {
        document.getElementById('cliente_id').value = clientId;
    }
    
    // =============================================
    // SISTEMA DE BUSCA DE EXERCÍCIOS PARA AVALIAÇÃO
    // =============================================
    
    // Variáveis globais para exercícios da avaliação
    window.evalSelectedExercises = [];
    window.evalExerciseData = [];
    
    // Função para buscar exercícios na avaliação
    async function searchEvalExercises() {
        const category = document.getElementById('eval-exercise-category').value;
        const level = document.getElementById('eval-exercise-level').value;
        const searchText = document.getElementById('eval-exercise-search').value;
        
        const params = new URLSearchParams();
        if (category) params.append('categoria', category);
        if (level) params.append('nivel', level);
        if (searchText) params.append('nome', searchText);
        params.append('limit', '12'); // Limitar para interface mais compacta
        
        try {
            const response = await fetch(`<?= Router::url('/exercises/search') ?>?${params}`);
            const data = await response.json();
            window.evalExerciseData = data.exercises || [];
            displayEvalExercises(window.evalExerciseData);
        } catch (error) {
            console.error('Erro ao buscar exercícios:', error);
            document.getElementById('eval-exercise-list').innerHTML = `
                <div class="col-span-full text-center py-6 text-red-500">
                    <i class="fas fa-exclamation-triangle text-3xl mb-2"></i>
                    <p class="text-sm">Erro ao carregar exercícios</p>
                </div>`;
        }
    }
    
    // Função para exibir exercícios na avaliação
    function displayEvalExercises(exercises) {
        const container = document.getElementById('eval-exercise-list');
        
        if (exercises.length === 0) {
            container.innerHTML = `
                <div class="col-span-full text-center py-6 text-gray-500">
                    <i class="fas fa-search text-3xl mb-2"></i>
                    <p class="text-sm">Nenhum exercício encontrado</p>
                </div>`;
            return;
        }
        
        container.innerHTML = exercises.map(exercise => `
            <div class="bg-gray-50 dark:bg-gray-700 rounded p-2 text-center hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors cursor-pointer" 
                 onclick="window.toggleEvalExercise(${exercise.id})" 
                 id="eval-ex-${exercise.id}">
                <div class="text-xs font-medium text-gray-900 dark:text-gray-100 mb-1 leading-tight">
                    ${exercise.nome.length > 25 ? exercise.nome.substring(0, 25) + '...' : exercise.nome}
                </div>
                <div class="text-xs text-gray-600 dark:text-gray-400">
                    ${exercise.categoria}
                </div>
                <div class="mt-1">
                    <i class="fas fa-plus text-green-600 text-xs"></i>
                </div>
            </div>
        `).join('');
        
    }
    
    // Função para alternar seleção de exercício (escopo global)
    window.toggleEvalExercise = function(exerciseId) {
        const exercise = window.evalExerciseData.find(ex => ex.id == exerciseId);
        if (!exercise) {
            return;
        }
        
        const index = window.evalSelectedExercises.findIndex(ex => ex.id == exerciseId);
        const element = document.getElementById(`eval-ex-${exerciseId}`);
        
        if (index >= 0) {
            // Remover da seleção
            window.evalSelectedExercises.splice(index, 1);
            element.classList.remove('bg-green-100', 'dark:bg-green-900/20', 'border-green-300');
            element.classList.add('bg-gray-50', 'dark:bg-gray-700');
            element.querySelector('i').className = 'fas fa-plus text-green-600 text-xs';
        } else {
            // Adicionar à seleção
            window.evalSelectedExercises.push(exercise);
            element.classList.remove('bg-gray-50', 'dark:bg-gray-700');
            element.classList.add('bg-green-100', 'dark:bg-green-900/20', 'border', 'border-green-300');
            element.querySelector('i').className = 'fas fa-check text-green-600 text-xs';
        }
        
        // Atualizar botão
        const generateBtn = document.getElementById('generate-recommendation-btn');
        if (generateBtn) {
            generateBtn.disabled = window.evalSelectedExercises.length === 0;
        }
    }
    
    // Função para gerar recomendação de treino
    window.generateRecommendationFromExercises = function() {
        
        if (window.evalSelectedExercises.length === 0) {
            alert('Selecione pelo menos um exercício');
            return;
        }
        
        let recommendation = '💪 PROGRAMA DE TREINAMENTO RECOMENDADO\\n\\n';
        
        // Agrupar por categoria
        const categories = {};
        window.evalSelectedExercises.forEach(exercise => {
            const cat = exercise.categoria || 'Outros';
            if (!categories[cat]) categories[cat] = [];
            categories[cat].push(exercise);
        });
        
        // Gerar texto da recomendação
        Object.keys(categories).forEach(category => {
            recommendation += `🏹 ${category.toUpperCase()}\n`;
            categories[category].forEach(exercise => {
                recommendation += `• ${exercise.nome}\n`;
            });
            recommendation += '\n';
        });
        
        recommendation += '📝 DIRETRIZES GERAIS:\n';
        recommendation += '• Frequência: 3-4x por semana\n';
        recommendation += '• Duração: 45-60 minutos\n';
        recommendation += '• Progressão gradual de intensidade\n';
        recommendation += '• Sempre incluir aquecimento e desaquecimento\n';
        recommendation += '• Respeitar limitações identificadas na avaliação\\n';
        
        const treinoSugeridoField = document.getElementById('treino_sugerido');
        if (treinoSugeridoField) {
            treinoSugeridoField.value = recommendation;
        }
    }
    
    // Event listeners para filtros de avaliação
    const evalFilters = ['eval-exercise-category', 'eval-exercise-level', 'eval-exercise-search'];
    evalFilters.forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.addEventListener('change', searchEvalExercises);
            element.addEventListener('input', debounceEval(searchEvalExercises, 300));
        }
    });
    
    // Função de debounce para avaliação
    function debounceEval(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        }
    }
    
    
    // Carregar exercícios iniciais
    setTimeout(() => {
        const categorySelect = document.getElementById('eval-exercise-category');
        if (categorySelect) {
            categorySelect.value = 'forca';
            searchEvalExercises();
        }
    }, 1000);
});
</script>