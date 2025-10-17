<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercícios - DRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Banco de Exercícios</h1>
            <p class="text-gray-600">Explore nossa biblioteca completa de exercícios em português</p>
            
            <?php if (isset($stats) && $stats): ?>
            <div class="mt-4 bg-blue-50 p-4 rounded-lg">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                    <div>
                        <div class="text-2xl font-bold text-blue-600"><?= $stats->total_exercicios ?></div>
                        <div class="text-sm text-gray-600">Exercícios</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-green-600"><?= $stats->total_categorias ?></div>
                        <div class="text-sm text-gray-600">Categorias</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-purple-600"><?= $stats->total_niveis ?></div>
                        <div class="text-sm text-gray-600">Níveis</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-orange-600"><?= $stats->total_equipamentos ?></div>
                        <div class="text-sm text-gray-600">Equipamentos</div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Filtros -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-xl font-semibold mb-4">Filtros</h2>
            <form method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome</label>
                    <input type="text" name="nome" value="<?= htmlspecialchars($_GET['nome'] ?? '') ?>" 
                           placeholder="Buscar por nome..." 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Categoria</label>
                    <select name="categoria" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Todas</option>
                        <?php if (isset($categories)): ?>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= htmlspecialchars($category->categoria) ?>" 
                                        <?= ($_GET['categoria'] ?? '') === $category->categoria ? 'selected' : '' ?>>
                                    <?= ucfirst($category->categoria) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nível</label>
                    <select name="nivel" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Todos</option>
                        <?php if (isset($levels)): ?>
                            <?php foreach ($levels as $level): ?>
                                <option value="<?= htmlspecialchars($level->nivel) ?>" 
                                        <?= ($_GET['nivel'] ?? '') === $level->nivel ? 'selected' : '' ?>>
                                    <?= ucfirst($level->nivel) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Equipamento</label>
                    <select name="equipamento" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Todos</option>
                        <?php if (isset($equipments)): ?>
                            <?php foreach ($equipments as $equipment): ?>
                                <option value="<?= htmlspecialchars($equipment->equipamento) ?>" 
                                        <?= ($_GET['equipamento'] ?? '') === $equipment->equipamento ? 'selected' : '' ?>>
                                    <?= ucfirst(str_replace('-', ' ', $equipment->equipamento)) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                
                <div class="flex items-end">
                    <button type="submit" 
                            class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        Filtrar
                    </button>
                </div>
            </form>
            
            <?php if (!empty($_GET) && array_filter($_GET)): ?>
                <div class="mt-4">
                    <a href="?" class="text-sm text-blue-600 hover:text-blue-800">
                        🔄 Limpar filtros
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Lista de Exercícios -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (isset($exercises) && !empty($exercises)): ?>
                <?php foreach ($exercises as $exercise): ?>
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-lg font-semibold text-gray-900 flex-1"><?= htmlspecialchars($exercise->nome) ?></h3>
                            <?php if ($exercise->categoria): ?>
                                <span class="ml-2 px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                    <?= ucfirst($exercise->categoria) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="space-y-2 text-sm text-gray-600 mb-4">
                            <?php if ($exercise->nivel): ?>
                                <div class="flex items-center">
                                    <span class="w-16 font-medium">Nível:</span>
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        <?= $exercise->nivel === 'iniciante' ? 'bg-green-100 text-green-800' : 
                                           ($exercise->nivel === 'intermediario' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') ?>">
                                        <?= ucfirst($exercise->nivel) ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($exercise->equipamento): ?>
                                <div class="flex items-center">
                                    <span class="w-16 font-medium">Equip.:</span>
                                    <span><?= ucfirst(str_replace('-', ' ', $exercise->equipamento)) ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <?php 
                            $musculos = json_decode($exercise->musculos_primarios ?? '[]', true);
                            if (!empty($musculos)): 
                            ?>
                                <div class="flex items-start">
                                    <span class="w-16 font-medium">Músculos:</span>
                                    <div class="flex flex-wrap gap-1">
                                        <?php foreach (array_slice($musculos, 0, 3) as $musculo): ?>
                                            <span class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded">
                                                <?= ucfirst($musculo) ?>
                                            </span>
                                        <?php endforeach; ?>
                                        <?php if (count($musculos) > 3): ?>
                                            <span class="text-xs text-gray-500">+<?= count($musculos) - 3 ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <button class="text-blue-600 hover:text-blue-800 text-sm font-medium"
                                    onclick="showExerciseDetails(<?= $exercise->id ?>)">
                                Ver detalhes
                            </button>
                            <?php if (isset($_GET['workout_id'])): ?>
                                <button class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700"
                                        onclick="addToWorkout(<?= $exercise->id ?>)">
                                    Adicionar
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center py-12">
                    <div class="text-gray-400 text-6xl mb-4">🏋️‍♂️</div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Nenhum exercício encontrado</h3>
                    <p class="text-gray-600 mb-4">Tente ajustar os filtros para encontrar exercícios.</p>
                    <a href="?" class="text-blue-600 hover:text-blue-800">Limpar filtros</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function showExerciseDetails(exerciseId) {
            // Aqui você pode implementar um modal ou navegar para página de detalhes
            window.open(`/exercises/${exerciseId}`, '_blank');
        }
        
        function addToWorkout(exerciseId) {
            const workoutId = <?= json_encode($_GET['workout_id'] ?? null) ?>;
            if (!workoutId) {
                alert('ID do treino não especificado');
                return;
            }
            
            // Implementar AJAX para adicionar exercício ao treino
            fetch('/exercises/add-to-workout', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `workout_id=${workoutId}&exercise_id=${exerciseId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Exercício adicionado com sucesso!');
                } else {
                    alert('Erro: ' + (data.error || 'Erro desconhecido'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Erro na comunicação com o servidor');
            });
        }
    </script>
</body>
</html>