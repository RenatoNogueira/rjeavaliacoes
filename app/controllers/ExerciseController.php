<?php

require_once __DIR__ . '/../models/Exercise.php';
require_once __DIR__ . '/../models/WorkoutExercise.php';

class ExerciseController
{
    /**
     * Listar exercícios com filtros
     */
    public function index()
    {
        $filters = [];
        
        if (isset($_GET['categoria']) && !empty($_GET['categoria'])) {
            $filters['categoria'] = $_GET['categoria'];
        }
        
        if (isset($_GET['nivel']) && !empty($_GET['nivel'])) {
            $filters['nivel'] = $_GET['nivel'];
        }
        
        if (isset($_GET['equipamento']) && !empty($_GET['equipamento'])) {
            $filters['equipamento'] = $_GET['equipamento'];
        }
        
        if (isset($_GET['musculo']) && !empty($_GET['musculo'])) {
            $filters['musculo'] = $_GET['musculo'];
        }
        
        if (isset($_GET['nome']) && !empty($_GET['nome'])) {
            $filters['nome'] = $_GET['nome'];
        }
        
        // Buscar exercícios
        if (!empty($filters)) {
            $exercises = Exercise::advancedSearch($filters);
        } else {
            $exercises = Exercise::all();
        }
        
        // Obter dados para os filtros
        $categories = Exercise::getCategories();
        $levels = Exercise::getLevels();
        $equipments = Exercise::getEquipments();
        
        $stats = Exercise::getStats();
        
        require_once __DIR__ . '/../views/exercises/index.php';
    }
    
    /**
     * Exibir detalhes de um exercício
     */
    public function show($id)
    {
        $exercise = Exercise::find($id);
        
        if (!$exercise) {
            header('HTTP/1.1 404 Not Found');
            die('Exercício não encontrado');
        }
        
        require_once __DIR__ . '/../views/exercises/show.php';
    }
    
    /**
     * API para buscar exercícios (AJAX)
     */
    public function search()
    {
        header('Content-Type: application/json');
        
        try {
            $query = $_GET['q'] ?? $_GET['nome'] ?? '';
            $categoria = $_GET['categoria'] ?? '';
            $nivel = $_GET['nivel'] ?? '';
            $equipamento = $_GET['equipamento'] ?? '';
            $limit = min((int)($_GET['limit'] ?? 20), 50); // Máximo 50
            
            $filters = [];
            if ($query) $filters['nome'] = $query;
            if ($categoria) $filters['categoria'] = $categoria;
            if ($nivel) $filters['nivel'] = $nivel;
            if ($equipamento) $filters['equipamento'] = $equipamento;
            
            $exercises = Exercise::advancedSearch($filters);
            
            // Limitar resultados
            $exercises = array_slice($exercises, 0, $limit);
            
            // Formatar para JSON
            $result = array_map(function($exercise) {
                return [
                    'id' => $exercise->id,
                    'exercise_id' => $exercise->exercise_id,
                    'nome' => $exercise->nome,
                    'categoria' => $exercise->categoria,
                    'nivel' => $exercise->nivel,
                    'equipamento' => $exercise->equipamento,
                    'musculos_primarios' => json_decode($exercise->musculos_primarios ?? '[]'),
                    'musculos_secundarios' => json_decode($exercise->musculos_secundarios ?? '[]')
                ];
            }, $exercises);
            
            echo json_encode([
                'success' => true,
                'exercises' => $result,
                'total' => count($exercises)
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => 'Erro ao buscar exercícios: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Adicionar exercício ao treino (AJAX)
     */
    public function addToWorkout()
    {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Método não permitido']);
            return;
        }
        
        $workoutId = $_POST['workout_id'] ?? null;
        $exerciseId = $_POST['exercise_id'] ?? null;
        
        if (!$workoutId || !$exerciseId) {
            http_response_code(400);
            echo json_encode(['error' => 'Dados obrigatórios não fornecidos']);
            return;
        }
        
        $data = [
            'series' => $_POST['series'] ?? null,
            'repeticoes' => $_POST['repeticoes'] ?? null,
            'peso' => $_POST['peso'] ?? null,
            'descanso' => $_POST['descanso'] ?? null,
            'observacoes' => $_POST['observacoes'] ?? null
        ];
        
        try {
            $result = WorkoutExercise::addToWorkout($workoutId, $exerciseId, $data);
            
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Exercício adicionado com sucesso']);
            } else {
                echo json_encode(['error' => 'Erro ao adicionar exercício']);
            }
        } catch (Exception $e) {
            echo json_encode(['error' => 'Erro: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Remover exercício do treino (AJAX)
     */
    public function removeFromWorkout()
    {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Método não permitido']);
            return;
        }
        
        $workoutId = $_POST['workout_id'] ?? null;
        $exerciseId = $_POST['exercise_id'] ?? null;
        
        if (!$workoutId || !$exerciseId) {
            http_response_code(400);
            echo json_encode(['error' => 'Dados obrigatórios não fornecidos']);
            return;
        }
        
        try {
            $result = WorkoutExercise::removeFromWorkout($workoutId, $exerciseId);
            
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Exercício removido com sucesso']);
            } else {
                echo json_encode(['error' => 'Erro ao remover exercício']);
            }
        } catch (Exception $e) {
            echo json_encode(['error' => 'Erro: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Gerar treino automático
     */
    public function generateAuto()
    {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Método não permitido']);
            return;
        }
        
        $workoutId = $_POST['workout_id'] ?? null;
        
        if (!$workoutId) {
            http_response_code(400);
            echo json_encode(['error' => 'ID do treino é obrigatório']);
            return;
        }
        
        $criteria = [
            'categoria' => $_POST['categoria'] ?? 'forca',
            'nivel' => $_POST['nivel'] ?? 'iniciante',
            'num_exercicios' => min((int)($_POST['num_exercicios'] ?? 8), 15) // Máximo 15
        ];
        
        try {
            $result = WorkoutExercise::generateAutoWorkout($workoutId, $criteria);
            
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Treino gerado automaticamente com sucesso']);
            } else {
                echo json_encode(['error' => 'Não foi possível gerar o treino automaticamente']);
            }
        } catch (Exception $e) {
            echo json_encode(['error' => 'Erro: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Obter exercícios de um treino (AJAX)
     */
    public function getWorkoutExercises($workoutId)
    {
        header('Content-Type: application/json');
        
        try {
            $exercises = WorkoutExercise::findByWorkout($workoutId);
            
            $result = array_map(function($exercise) {
                return [
                    'id' => $exercise->id,
                    'exercicio_id' => $exercise->exercicio_id,
                    'nome' => $exercise->nome,
                    'categoria' => $exercise->categoria,
                    'ordem' => $exercise->ordem,
                    'series' => $exercise->series,
                    'repeticoes' => $exercise->repeticoes,
                    'peso' => $exercise->peso,
                    'descanso' => $exercise->descanso,
                    'observacoes' => $exercise->observacoes,
                    'instrucoes' => json_decode($exercise->instrucoes ?? '[]'),
                    'imagens' => json_decode($exercise->imagens ?? '[]')
                ];
            }, $exercises);
            
            echo json_encode([
                'exercises' => $result,
                'total' => count($exercises)
            ]);
        } catch (Exception $e) {
            echo json_encode(['error' => 'Erro: ' . $e->getMessage()]);
        }
    }
}