<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div class="flex items-center space-x-4">
            <a href="<?= Router::url('/workouts/' . $workout->id) ?>"
                class="text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300">
                <i class="fas fa-arrow-left text-lg"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Editar Treino</h1>
        </div>
    </div>

    <!-- Informações do Cliente -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
            <i class="fas fa-user mr-2 text-green-600"></i>
            Informações do Cliente
        </h2>

        <input type="hidden" name="nome"
            value="<?= isset($workout->nome) ? htmlspecialchars($workout->nome) : 'Treino ' . date('d/m/Y H:i') ?>">

        <div class="flex items-center space-x-4">
            <?php if ($client->foto): ?>
            <img src="/DRM/public/uploads/<?= $client->foto ?>" alt="Foto" class="h-16 w-16 rounded-full object-cover">
            <?php else: ?>
            <div class="h-16 w-16 rounded-full bg-gray-200 dark:bg-gray-600 flex items-center justify-center">
                <i class="fas fa-user text-gray-400 text-2xl"></i>
            </div>
            <?php endif; ?>
            <div>
                <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100">
                    <?= htmlspecialchars($client->nome) ?></h3>
                <?php if ($evaluation): ?>
                <p class="text-gray-600 dark:text-gray-400">
                    Avaliação: <?= date('d/m/Y', strtotime($evaluation->data_avaliacao)) ?>
                    | IMC: <?= number_format($evaluation->imc, 1) ?>
                    <?php if ($evaluation->percentual_gordura): ?>
                    | <?= number_format($evaluation->percentual_gordura, 1) ?>% gordura
                    <?php endif; ?>
                </p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <form method="POST" action="<?= Router::url('/workouts/' . $workout->id . '/edit') ?>" class="space-y-6">
        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

        <!-- Informações Básicas -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                <i class="fas fa-info-circle mr-2 text-green-600"></i>
                Informações Básicas
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="cliente_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Cliente <span class="text-red-500">*</span>
                    </label>
                    <select id="cliente_id" name="cliente_id" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        <?php foreach ($clients as $clientOption): ?>
                        <option value="<?= $clientOption->id ?>"
                            <?= $clientOption->id == $workout->cliente_id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($clientOption->nome) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="objetivo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Objetivo <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="objetivo" name="objetivo" required
                        value="<?= htmlspecialchars($workout->objetivo) ?>"
                        placeholder="Ex: Hipertrofia muscular, Perda de gordura, Condicionamento..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>

                <div>
                    <label for="duracao" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Duração (minutos) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="duracao" name="duracao" required min="15" max="180"
                        value="<?= $workout->duracao ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>

                <div>
                    <label for="dias_semana" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Dias por semana <span class="text-red-500">*</span>
                    </label>
                    <select id="dias_semana" name="dias_semana" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        <option value="2" <?= $workout->dias_semana == 2 ? 'selected' : '' ?>>2 dias</option>
                        <option value="3" <?= $workout->dias_semana == 3 ? 'selected' : '' ?>>3 dias</option>
                        <option value="4" <?= $workout->dias_semana == 4 ? 'selected' : '' ?>>4 dias</option>
                        <option value="5" <?= $workout->dias_semana == 5 ? 'selected' : '' ?>>5 dias</option>
                        <option value="6" <?= $workout->dias_semana == 6 ? 'selected' : '' ?>>6 dias</option>
                        <option value="7" <?= $workout->dias_semana == 7 ? 'selected' : '' ?>>7 dias</option>
                    </select>
                </div>

                <div>
                    <label for="data_inicio" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Data de início <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="data_inicio" name="data_inicio" required value="<?= $workout->data_inicio ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>

                <div>
                    <label for="data_fim" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Data de término (opcional)
                    </label>
                    <input type="date" id="data_fim" name="data_fim" value="<?= $workout->data_fim ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
            </div>
        </div>

        <!-- Seletor de Exercícios -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                <i class="fas fa-search mr-2 text-green-600"></i>
                Banco de Exercícios
            </h2>

            <!-- Filtros de Exercícios -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Categoria</label>
                    <select id="exercise-category"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        <option value="">Todas</option>
                        <option value="forca">Força</option>
                        <option value="cardio">Cardio</option>
                        <option value="alongamento">Alongamento</option>
                        <option value="pliometria">Pliometria</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nível</label>
                    <select id="exercise-level"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        <option value="">Todos</option>
                        <option value="iniciante">Iniciante</option>
                        <option value="intermediario">Intermediário</option>
                        <option value="avancado">Avançado</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Equipamento</label>
                    <select id="exercise-equipment"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        <option value="">Todos</option>
                        <option value="peso-do-corpo">Peso Corporal</option>
                        <option value="halteres">Halteres</option>
                        <option value="barra">Barra</option>
                        <option value="maquina">Máquina</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Buscar</label>
                    <input type="text" id="exercise-search" placeholder="Nome do exercício..."
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                </div>
            </div>

            <!-- Lista de Exercícios -->
            <div id="exercise-list"
                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 mb-4 max-h-80 overflow-y-auto">
                <div class="col-span-full text-center py-8 text-gray-500">
                    <i class="fas fa-dumbbell text-4xl mb-2"></i>
                    <p>Use os filtros acima para encontrar exercícios</p>
                </div>
            </div>

            <!-- Exercícios Selecionados -->
            <div id="selected-exercises" class="hidden">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3">
                    <i class="fas fa-list mr-2 text-green-600"></i>
                    Exercícios Selecionados (<span id="selected-count">0</span>)
                </h3>
                <div id="selected-list" class="space-y-2 mb-4 max-h-60 overflow-y-auto">
                </div>
                <div class="flex justify-between items-center">
                    <button type="button" onclick="clearSelectedExercises()"
                        class="text-sm text-red-600 hover:text-red-800">
                        <i class="fas fa-trash mr-1"></i> Limpar Seleção
                    </button>
                    <button type="button" onclick="generateWorkoutFromExercises()"
                        class="px-4 py-2 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                        <i class="fas fa-magic mr-2"></i> Gerar Treino
                    </button>
                </div>
            </div>
        </div>

        <!-- Plano de Treino -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                <i class="fas fa-dumbbell mr-2 text-green-600"></i>
                Plano de Treino <span class="text-red-500">*</span>
            </h2>

            <div class="space-y-4">
                <?php if ($evaluation): ?>
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-lg font-medium text-blue-800 dark:text-blue-300">
                            <i class="fas fa-lightbulb mr-2"></i>
                            Gerar nova sugestão baseada na avaliação física
                        </h3>
                        <button type="button" onclick="generateNewSuggestion()"
                            class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-1 px-3 rounded-lg transition-colors duration-200">
                            <i class="fas fa-magic mr-1"></i> Gerar Sugestão
                        </button>
                    </div>
                    <p class="text-sm text-blue-700 dark:text-blue-300">
                        Clique no botão acima para gerar uma nova sugestão de treino baseada nos dados da avaliação
                        física.
                    </p>
                </div>
                <?php endif; ?>

                <?php if (!$evaluation): ?>
                <!-- Modelo de treino básico -->
                <div
                    class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-lg font-medium text-green-800 dark:text-green-300">
                            <i class="fas fa-lightbulb mr-2"></i>
                            Modelo de treino básico
                        </h3>
                        <button type="button" onclick="useDefaultTemplate()"
                            class="bg-green-600 hover:bg-green-700 text-white text-sm font-medium py-1 px-3 rounded-lg transition-colors duration-200">
                            <i class="fas fa-magic mr-1"></i> Usar Modelo
                        </button>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded p-3 max-h-40 overflow-y-auto">
                        <pre class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-wrap" id="defaultTemplate">💪 TREINO BÁSICO - HIPERTROFIA

🎯 DIVISÃO ABC (3x por semana)

TREINO A - PEITO, OMBROS E TRÍCEPS
• Aquecimento: 10 min esteira/bicicleta
• Supino reto: 4x 8-12 reps
• Inclinado com halteres: 3x 10-12 reps
• Desenvolvimento: 4x 8-10 reps
• Elevação lateral: 3x 12-15 reps
• Tríceps testa: 3x 10-12 reps
• Tríceps corda: 3x 12-15 reps

TREINO B - COSTAS E BÍCEPS
• Aquecimento: 10 min
• Puxada frontal: 4x 8-12 reps
• Remada baixa: 4x 8-12 reps
• Remada unilateral: 3x 10-12 reps cada
• Bíceps direto: 4x 10-12 reps
• Bíceps martelo: 3x 12-15 reps

TREINO C - PERNAS E GLÚTEOS
• Aquecimento: 10 min
• Agachamento: 4x 8-12 reps
• Leg press: 4x 12-15 reps
• Cadeira extensora: 3x 15-20 reps
• Mesa flexora: 3x 12-15 reps
• Panturrilha: 4x 15-20 reps

📝 OBSERVAÇÕES:
• Descanso: 60-90s entre séries
• Progressão semanal de carga
• Hidratação durante o treino</pre>
                    </div>
                </div>
                <?php endif; ?>

                <div>
                    <textarea id="treino" name="treino" rows="15" required
                        placeholder="Descreva o plano de treino detalhado..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"><?= htmlspecialchars($workout->treino) ?></textarea>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        Inclua exercícios, séries, repetições, intervalos e observações importantes.
                    </p>
                </div>
            </div>
        </div>

        <!-- Observações -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                <i class="fas fa-sticky-note mr-2 text-green-600"></i>
                Observações
            </h2>

            <div>
                <textarea id="observacoes" name="observacoes" rows="4"
                    placeholder="Restrições, adaptações necessárias, recomendações especiais..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"><?= htmlspecialchars($workout->observacoes) ?></textarea>
            </div>
        </div>

        <!-- Resumo do Treino -->
        <div id="workout-summary" class="bg-blue-50 dark:bg-blue-900/20 rounded-lg shadow-md p-6 hidden">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                <i class="fas fa-chart-bar mr-2 text-blue-600"></i>
                Resumo do Treino
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div class="bg-white dark:bg-gray-700 rounded-lg p-3">
                    <span class="text-gray-500 dark:text-gray-400">Cliente:</span>
                    <p class="font-medium" id="summary-client">--</p>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-lg p-3">
                    <span class="text-gray-500 dark:text-gray-400">Objetivo:</span>
                    <p class="font-medium" id="summary-goal">--</p>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-lg p-3">
                    <span class="text-gray-500 dark:text-gray-400">Frequência:</span>
                    <p class="font-medium" id="summary-frequency">--</p>
                </div>
            </div>
        </div>

        <!-- Botões de Ação -->
        <div class="flex justify-between items-center pt-6 border-t border-gray-200 dark:border-gray-700">
            <div>
                <button type="button" onclick="confirmDelete()"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-trash mr-2"></i> Excluir Treino
                </button>
            </div>

            <div class="flex space-x-4">
                <a href="<?= Router::url('/workouts/' . $workout->id) ?>"
                    class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700 transition-colors duration-200">
                    Cancelar
                </a>
                <button type="submit"
                    class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-save mr-2"></i>
                    Salvar Alterações
                </button>
            </div>
        </div>
    </form>
</div>

<script>
<?php if ($evaluation): ?>

function generateNewSuggestion() {
    if (!confirm('Isso irá substituir o conteúdo atual do treino. Deseja continuar?')) {
        return;
    }

    fetch('<?= Router::url('/workouts/generate-suggestion') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'evaluation_id=<?= $evaluation->id ?>'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('treino').value = data.suggestion;
                alert('Nova sugestão gerada com sucesso!');
                updateSummary();
            } else {
                alert('Erro ao gerar sugestão: ' + (data.error || 'Erro desconhecido'));
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao gerar sugestão. Tente novamente.');
        });
}
<?php endif; ?>

<?php if (!$evaluation): ?>

function useDefaultTemplate() {
    if (!confirm('Isso irá substituir o conteúdo atual do treino. Deseja continuar?')) {
        return;
    }
    const template = document.getElementById('defaultTemplate').textContent;
    document.getElementById('treino').value = template;
    updateSummary();
}
<?php endif; ?>

// Validação e atualização em tempo real
function updateSummary() {
    const clientSelect = document.getElementById('cliente_id');
    const goalInput = document.getElementById('objetivo');
    const daysSelect = document.getElementById('dias_semana');
    const durationInput = document.getElementById('duracao');
    const workoutText = document.getElementById('treino');

    const summary = document.getElementById('workout-summary');

    // Atualizar resumo
    const clientName = clientSelect.options[clientSelect.selectedIndex]?.text || '--';
    const goal = goalInput.value || '--';
    const frequency = daysSelect.value ? `${daysSelect.value} dias/semana (${durationInput.value || 60} min)` : '--';

    document.getElementById('summary-client').textContent = clientName;
    document.getElementById('summary-goal').textContent = goal;
    document.getElementById('summary-frequency').textContent = frequency;

    // Mostrar/esconder resumo
    const hasBasicData = goal && daysSelect.value && workoutText.value.trim().length > 50;
    if (hasBasicData) {
        summary.classList.remove('hidden');
    } else {
        summary.classList.add('hidden');
    }
}

// Event listeners para atualização em tempo real
document.addEventListener('DOMContentLoaded', function() {
    const inputs = ['cliente_id', 'objetivo', 'dias_semana', 'duracao', 'treino'];
    inputs.forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.addEventListener('input', updateSummary);
            element.addEventListener('change', updateSummary);
        }
    });

    updateSummary();
});

// =============================================
// SISTEMA DE SELEÇÃO DE EXERCÍCIOS
// =============================================

let selectedExercises = [];
let exerciseData = [];

// Função para buscar exercícios
async function searchExercises() {
    const category = document.getElementById('exercise-category').value;
    const level = document.getElementById('exercise-level').value;
    const equipment = document.getElementById('exercise-equipment').value;
    const searchText = document.getElementById('exercise-search').value;

    const params = new URLSearchParams();
    if (category) params.append('categoria', category);
    if (level) params.append('nivel', level);
    if (equipment) params.append('equipamento', equipment);
    if (searchText) params.append('nome', searchText);

    try {
        const response = await fetch(`<?= Router::url('/exercises/search') ?>?${params}`);
        const data = await response.json();
        exerciseData = data.exercises || [];
        displayExercises(exerciseData);
    } catch (error) {
        console.error('Erro ao buscar exercícios:', error);
        document.getElementById('exercise-list').innerHTML = `
        <div class="col-span-full text-center py-8 text-red-500">
            <i class="fas fa-exclamation-triangle text-4xl mb-2"></i>
            <p>Erro ao carregar exercícios</p>
        </div>`;
    }
}

// Função para exibir exercícios
function displayExercises(exercises) {
    const container = document.getElementById('exercise-list');

    if (exercises.length === 0) {
        container.innerHTML = `
        <div class="col-span-full text-center py-8 text-gray-500">
            <i class="fas fa-search text-4xl mb-2"></i>
            <p>Nenhum exercício encontrado</p>
        </div>`;
        return;
    }

    container.innerHTML = exercises.map(exercise => `
    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">
        <div class="flex justify-between items-start mb-2">
            <h4 class="font-medium text-sm text-gray-900 dark:text-gray-100 leading-tight">
                ${exercise.nome}
            </h4>
            <button type="button" onclick="selectExercise(${exercise.id})"
                    class="ml-2 px-2 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700 flex-shrink-0">
                <i class="fas fa-plus"></i>
            </button>
        </div>
        <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
            ${exercise.categoria ? `<div><span class="font-medium">Cat:</span> ${exercise.categoria}</div>` : ''}
            ${exercise.nivel ? `<div><span class="font-medium">Nível:</span> ${exercise.nivel}</div>` : ''}
            ${exercise.equipamento ? `<div><span class="font-medium">Equip:</span> ${exercise.equipamento}</div>` : ''}
        </div>
    </div>
`).join('');
}

// Função para selecionar um exercício
function selectExercise(exerciseId) {
    const exercise = exerciseData.find(ex => ex.id == exerciseId);
    if (!exercise) return;

    // Evitar duplicatas
    if (selectedExercises.find(ex => ex.id == exerciseId)) {
        alert('Este exercício já foi selecionado!');
        return;
    }

    // Adicionar à lista de selecionados
    selectedExercises.push({
        id: exercise.id,
        nome: exercise.nome,
        categoria: exercise.categoria,
        nivel: exercise.nivel,
        equipamento: exercise.equipamento,
        series: 3,
        repeticoes: '10-12',
        descanso: '60s'
    });

    updateSelectedExercises();
}

// Função para atualizar a lista de exercícios selecionados
function updateSelectedExercises() {
    const container = document.getElementById('selected-exercises');
    const list = document.getElementById('selected-list');
    const count = document.getElementById('selected-count');

    count.textContent = selectedExercises.length;

    if (selectedExercises.length === 0) {
        container.classList.add('hidden');
        return;
    }

    container.classList.remove('hidden');

    list.innerHTML = selectedExercises.map((exercise, index) => `
    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-3 flex items-center justify-between">
        <div class="flex-1">
            <h5 class="font-medium text-sm text-gray-900 dark:text-gray-100">${exercise.nome}</h5>
            <div class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                ${exercise.categoria} | ${exercise.nivel} | ${exercise.equipamento}
            </div>
        </div>
        <div class="flex items-center space-x-2 ml-4">
            <input type="number" value="${exercise.series}" min="1" max="10"
                   onchange="updateExerciseField(${index}, 'series', this.value)"
                   class="w-12 px-1 py-1 text-xs border rounded text-center dark:bg-gray-700 dark:border-gray-600"
                   title="Séries">
            <input type="text" value="${exercise.repeticoes}"
                   onchange="updateExerciseField(${index}, 'repeticoes', this.value)"
                   class="w-16 px-1 py-1 text-xs border rounded text-center dark:bg-gray-700 dark:border-gray-600"
                   title="Repetições">
            <input type="text" value="${exercise.descanso}"
                   onchange="updateExerciseField(${index}, 'descanso', this.value)"
                   class="w-12 px-1 py-1 text-xs border rounded text-center dark:bg-gray-700 dark:border-gray-600"
                   title="Descanso">
            <button type="button" onclick="removeExercise(${index})"
                    class="text-red-600 hover:text-red-800 ml-2">
                <i class="fas fa-trash text-xs"></i>
            </button>
        </div>
    </div>
`).join('');
}

// Função para atualizar campo do exercício
function updateExerciseField(index, field, value) {
    if (selectedExercises[index]) {
        selectedExercises[index][field] = value;
    }
}

// Função para remover exercício da seleção
function removeExercise(index) {
    selectedExercises.splice(index, 1);
    updateSelectedExercises();
}

// Função para limpar seleção
function clearSelectedExercises() {
    if (selectedExercises.length > 0 && confirm('Deseja limpar todos os exercícios selecionados?')) {
        selectedExercises = [];
        updateSelectedExercises();
    }
}

// Função para gerar treino a partir dos exercícios selecionados
function generateWorkoutFromExercises() {
    if (selectedExercises.length === 0) {
        alert('Selecione pelo menos um exercício');
        return;
    }

    if (!confirm('Isso irá substituir o conteúdo atual do treino. Deseja continuar?')) {
        return;
    }

    let workoutText = '💪 TREINO PERSONALIZADO\n\n';

    // Agrupar por categoria
    const categories = {};
    selectedExercises.forEach(exercise => {
        const cat = exercise.categoria || 'Outros';
        if (!categories[cat]) categories[cat] = [];
        categories[cat].push(exercise);
    });

    // Gerar texto do treino
    Object.keys(categories).forEach(category => {
        workoutText += `🏹 ${category.toUpperCase()}\n`;
        categories[category].forEach(exercise => {
            workoutText +=
                `• ${exercise.nome}: ${exercise.series}x ${exercise.repeticoes} (${exercise.descanso} descanso)\n`;
        });
        workoutText += '\n';
    });

    workoutText += '📝 OBSERVAÇÕES:\n';
    workoutText += '• Aquecimento: 5-10 minutos\n';
    workoutText += '• Exercícios baseados no banco de dados\n';
    workoutText += '• Ajuste cargas conforme progressão\n';

    document.getElementById('treino').value = workoutText;
    updateSummary();
}

// Event listeners para filtros de exercícios
document.addEventListener('DOMContentLoaded', function() {
    const filters = ['exercise-category', 'exercise-level', 'exercise-equipment', 'exercise-search'];
    filters.forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.addEventListener('change', searchExercises);
            element.addEventListener('input', debounce(searchExercises, 300));
        }
    });

    // Buscar exercícios populares ao carregar
    setTimeout(() => {
        document.getElementById('exercise-category').value = 'forca';
        searchExercises();
    }, 500);
});

// Função de debounce para busca
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Validação de datas
document.getElementById('data_inicio').addEventListener('change', function() {
    const dataInicio = this.value;
    const dataFim = document.getElementById('data_fim');

    if (dataFim.value && dataFim.value < dataInicio) {
        dataFim.value = '';
    }

    dataFim.min = dataInicio;
});

document.getElementById('data_fim').addEventListener('change', function() {
    const dataInicio = document.getElementById('data_inicio').value;

    if (this.value && dataInicio && this.value < dataInicio) {
        alert('Data de término deve ser posterior à data de início');
        this.value = '';
    }
});

// Modal de exclusão
function confirmDelete() {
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
</script>

<!-- Modal de confirmação de exclusão -->
<div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 dark:bg-red-900">
                <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 text-xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mt-4">Confirmar Exclusão</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Tem certeza que deseja excluir este treino? Esta ação não pode ser desfeita e o treino completo será
                    removido permanentemente.
                </p>
            </div>
            <div class="items-center px-4 py-3">
                <button onclick="closeDeleteModal()"
                    class="px-4 py-2 bg-gray-200 text-gray-800 text-base font-medium rounded-md shadow-sm hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 mr-2">
                    Cancelar
                </button>
                <form method="POST" action="<?= Router::url('/workouts/' . $workout->id . '/delete') ?>" class="inline">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                    <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                        Excluir
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>