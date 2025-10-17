<?php

class WorkoutController extends Controller
{
    protected function requiresAuth()
    {
        return true;
    }

    /**
     * Lista todos os treinos do usuário
     */
    public function index()
    {
        $userId = $this->getCurrentUserId();
        $workouts = Workout::findByUser($userId);

        // Estatísticas
        $totalWorkouts = count($workouts);
        $activeWorkouts = 0;
        $scheduledWorkouts = 0;
        $finishedWorkouts = 0;

        foreach ($workouts as $workoutData) {
            // $workoutData é um array, criar objeto temporário para usar métodos
            $workoutObj = new Workout();
            $workoutObj->data_inicio = $workoutData['data_inicio'];
            $workoutObj->data_fim = $workoutData['data_fim'];

            switch ($workoutObj->getStatus()) {
                case 'ativo':
                    $activeWorkouts++;
                    break;
                case 'agendado':
                    $scheduledWorkouts++;
                    break;
                case 'finalizado':
                    $finishedWorkouts++;
                    break;
            }
        }

        $this->view('workouts/index', [
            'workouts' => $workouts,
            'stats' => [
                'total' => $totalWorkouts,
                'active' => $activeWorkouts,
                'scheduled' => $scheduledWorkouts,
                'finished' => $finishedWorkouts
            ]
        ]);
    }

    /**
     * Exibe detalhes de um treino específico
     */
    public function show()
    {
        $id = Router::getParam(0);
        $userId = $this->getCurrentUserId();

        $workout = Workout::findWithDetails($id);
        if (!$workout || $workout['usuario_id'] != $userId) {
            $this->redirectWithMessage('/workouts', 'error', 'Treino não encontrado');
            return;
        }

        // Criar objeto temporário para usar métodos de status
        $workoutObj = new Workout();
        $workoutObj->data_inicio = $workout['data_inicio'];
        $workoutObj->data_fim = $workout['data_fim'];

        $this->view('workouts/show', [
            'workout' => $workout,
            'workoutObj' => $workoutObj
        ]);
    }

    /**
     * Exibe formulário para criar novo treino
     */
    public function create()
    {
        $evaluationId = $_GET['evaluation_id'] ?? null;
        $clientId = $_GET['client_id'] ?? null;
        $userId = $this->getCurrentUserId();

        // Se veio de uma avaliação específica
        if ($evaluationId) {
            $evaluation = Evaluation::find($evaluationId);
            if (!$evaluation || $evaluation->usuario_id != $userId) {
                $this->redirectWithMessage('/evaluations', 'error', 'Avaliação não encontrada');
                return;
            }

            // Verificar se já existe treino para esta avaliação
            if (Workout::existsForEvaluation($evaluationId, $userId)) {
                $this->redirectWithMessage("/evaluations/$evaluationId", 'error', 'Já existe um treino criado para esta avaliação');
                return;
            }

            $client = Client::find($evaluation->cliente_id);
            $suggestedWorkout = Workout::generateSuggestion($evaluation->toArray(), $client->sexo ?? null);
            $defaultGoal = ($evaluation->imc > 25) ? "Perda de gordura" : "Hipertrofia muscular";

            $this->view('workouts/create', [
                'evaluation' => $evaluation,
                'client' => $client,
                'suggested_workout' => $suggestedWorkout,
                'default_goal' => $defaultGoal,
                'csrf_token' => $this->generateCSRF()
            ]);
        } else {
            // Criar treino sem avaliação específica
            $clients = Client::findByUser($userId);

            // Verificar se há clientes cadastrados
            if (empty($clients)) {
                $this->redirectWithMessage('/clients', 'error', 'Você precisa cadastrar pelo menos um cliente antes de criar um treino. Clique em "Novo Cliente" para começar.');
                return;
            }

            $this->view('workouts/create', [
                'clients' => $clients,
                'evaluation' => null,
                'client' => null,
                'suggested_workout' => null,
                'default_goal' => 'Hipertrofia muscular',
                'csrf_token' => $this->generateCSRF()
            ]);
        }
    }

    /**
     * Salva novo treino
     */
    public function store()
    {
        $data = $this->sanitize($_POST);
        $csrfToken = $_POST['csrf_token'] ?? '';

        // Validate CSRF token
        if (!$this->validateCSRF($csrfToken)) {
            $this->redirectWithMessage('/workouts/create', 'error', 'Token de segurança inválido');
            return;
        }

        // Validate required fields
        $required = ['cliente_id', 'objetivo', 'treino', 'duracao', 'dias_semana', 'data_inicio'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                $this->redirectWithMessage('/workouts/create', 'error', 'Todos os campos obrigatórios devem ser preenchidos');
                return;
            }
        }

        // Validate numeric fields
        if (!is_numeric($data['duracao']) || $data['duracao'] < 15 || $data['duracao'] > 180) {
            $this->redirectWithMessage('/workouts/create', 'error', 'Duração deve ser entre 15 e 180 minutos');
            return;
        }

        if (!is_numeric($data['dias_semana']) || $data['dias_semana'] < 1 || $data['dias_semana'] > 7) {
            $this->redirectWithMessage('/workouts/create', 'error', 'Dias por semana deve ser entre 1 e 7');
            return;
        }

        // Validate dates
        if (!empty($data['data_fim']) && $data['data_fim'] < $data['data_inicio']) {
            $this->redirectWithMessage('/workouts/create', 'error', 'Data de término deve ser posterior à data de início');
            return;
        }

        // Create workout
        $workout = new Workout();
        $workout->cliente_id = $data['cliente_id'];
        $workout->avaliacao_id = $data['avaliacao_id'] ?? null;
        $workout->objetivo = $data['objetivo'];
        $workout->treino = $data['treino'];
        $workout->duracao = intval($data['duracao']);
        $workout->dias_semana = intval($data['dias_semana']);
        $workout->observacoes = $data['observacoes'] ?? null;
        $workout->data_inicio = $data['data_inicio'];
        $workout->data_fim = !empty($data['data_fim']) ? $data['data_fim'] : null;
        $workout->usuario_id = $this->getCurrentUserId();

        $workout->nome = "Treino " . date('d/m/Y H:i');

        if ($workout->save()) {
            $redirectUrl = $workout->avaliacao_id ? "/evaluations/{$workout->avaliacao_id}" : "/workouts/{$workout->id}";
            $this->redirectWithMessage($redirectUrl, 'success', 'Treino criado com sucesso!');
        } else {
            $this->redirectWithMessage('/workouts/create', 'error', 'Erro ao criar treino. Tente novamente.');
        }
    }

    /**
     * Exibe formulário para editar treino
     */
    public function edit()
    {
        $id = Router::getParam(0);
        $userId = $this->getCurrentUserId();

        $workout = Workout::find($id);
        if (!$workout || $workout->usuario_id != $userId) {
            $this->redirectWithMessage('/workouts', 'error', 'Treino não encontrado');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->update();
        }

        $clients = Client::findByUser($userId);
        $client = Client::find($workout->cliente_id);
        $evaluation = $workout->avaliacao_id ? Evaluation::find($workout->avaliacao_id) : null;

        $this->view('workouts/edit', [
            'workout' => $workout,
            'clients' => $clients,
            'client' => $client,
            'evaluation' => $evaluation,
            'csrf_token' => $this->generateCSRF()
        ]);
    }

    /**
     * Atualiza treino existente
     */
    public function update()
    {
        $id = Router::getParam(0);
        $userId = $this->getCurrentUserId();

        $workout = Workout::find($id);
        if (!$workout || $workout->usuario_id != $userId) {
            $this->redirectWithMessage('/workouts', 'error', 'Treino não encontrado');
            return;
        }

        $data = $this->sanitize($_POST);
        $csrfToken = $_POST['csrf_token'] ?? '';

        // Validate CSRF token
        if (!$this->validateCSRF($csrfToken)) {
            $this->redirectWithMessage("/workouts/{$workout->id}/edit", 'error', 'Token de segurança inválido');
            return;
        }

        // Validate required fields
        $required = ['cliente_id', 'objetivo', 'treino', 'duracao', 'dias_semana', 'data_inicio'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                $this->redirectWithMessage("/workouts/{$workout->id}/edit", 'error', 'Todos os campos obrigatórios devem ser preenchidos');
                return;
            }
        }

        // Validate numeric fields
        if (!is_numeric($data['duracao']) || $data['duracao'] < 15 || $data['duracao'] > 180) {
            $this->redirectWithMessage("/workouts/{$workout->id}/edit", 'error', 'Duração deve ser entre 15 e 180 minutos');
            return;
        }

        if (!is_numeric($data['dias_semana']) || $data['dias_semana'] < 1 || $data['dias_semana'] > 7) {
            $this->redirectWithMessage("/workouts/{$workout->id}/edit", 'error', 'Dias por semana deve ser entre 1 e 7');
            return;
        }

        // Validate dates
        if (!empty($data['data_fim']) && $data['data_fim'] < $data['data_inicio']) {
            $this->redirectWithMessage("/workouts/{$workout->id}/edit", 'error', 'Data de término deve ser posterior à data de início');
            return;
        }

        // Update workout
        $workout->cliente_id = $data['cliente_id'];
        $workout->objetivo = $data['objetivo'];
        $workout->treino = $data['treino'];
        $workout->duracao = intval($data['duracao']);
        $workout->dias_semana = intval($data['dias_semana']);
        $workout->observacoes = $data['observacoes'] ?? null;
        $workout->data_inicio = $data['data_inicio'];
        $workout->data_fim = !empty($data['data_fim']) ? $data['data_fim'] : null;

        if (empty($workout->nome)) {
            $workout->nome = "Treino " . date('d/m/Y H:i');
        }

        if ($workout->save()) {
            $this->redirectWithMessage("/workouts/{$workout->id}", 'success', 'Treino atualizado com sucesso!');
        } else {
            $this->redirectWithMessage("/workouts/{$workout->id}/edit", 'error', 'Erro ao atualizar treino. Tente novamente.');
        }
    }

    /**
     * Remove treino
     */
    public function destroy()
    {
        $id = Router::getParam(0);
        $userId = $this->getCurrentUserId();

        $workout = Workout::find($id);
        if (!$workout || $workout->usuario_id != $userId) {
            $this->redirectWithMessage('/workouts', 'error', 'Treino não encontrado');
            return;
        }

        if ($workout->delete()) {
            $this->redirectWithMessage('/workouts', 'success', 'Treino removido com sucesso!');
        } else {
            $this->redirectWithMessage('/workouts', 'error', 'Erro ao remover treino. Tente novamente.');
        }
    }

    /**
     * API: Gerar sugestão de treino baseada em avaliação
     */
    public function generateSuggestion()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Método não permitido']);
            return;
        }

        $evaluationId = $_POST['evaluation_id'] ?? null;
        $userId = $this->getCurrentUserId();

        if (!$evaluationId) {
            http_response_code(400);
            echo json_encode(['error' => 'ID da avaliação é obrigatório']);
            return;
        }

        $evaluation = Evaluation::find($evaluationId);
        if (!$evaluation || $evaluation->usuario_id != $userId) {
            http_response_code(404);
            echo json_encode(['error' => 'Avaliação não encontrada']);
            return;
        }

        $client = Client::find($evaluation->cliente_id);
        $suggestion = Workout::generateSuggestion($evaluation->toArray(), $client->sexo ?? null);

        echo json_encode([
            'success' => true,
            'suggestion' => $suggestion
        ]);
    }

    /**
     * Lista treinos de um cliente específico
     */
    public function byClient()
    {
        $clientId = Router::getParam(0);
        $userId = $this->getCurrentUserId();

        $client = Client::find($clientId);
        if (!$client || $client->usuario_id != $userId) {
            $this->redirectWithMessage('/clients', 'error', 'Cliente não encontrado');
            return;
        }

        $workouts = Workout::findByClient($clientId, $userId);

        $this->view('workouts/by-client', [
            'client' => $client,
            'workouts' => $workouts
        ]);
    }
}