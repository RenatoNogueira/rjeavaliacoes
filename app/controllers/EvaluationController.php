<?php

class EvaluationController extends Controller
{
    public function index()
    {
        $userId = $this->getCurrentUserId();
        $clientSearch = $_GET['client_search'] ?? '';
        $dateFrom = $_GET['date_from'] ?? '';
        $dateTo = $_GET['date_to'] ?? '';
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 12;

        $offset = ($page - 1) * $perPage;
        $evaluations = Evaluation::getWithFilters([
            'usuario_id' => $userId,
            'search' => $clientSearch,
            'data_inicio' => $dateFrom,
            'data_fim' => $dateTo,
        ], $perPage, $offset);

        // Get total count for pagination
        $totalCount = Evaluation::getTotalCount([
            'usuario_id' => $userId,
            'search' => $clientSearch,
            'data_inicio' => $dateFrom,
            'data_fim' => $dateTo,
        ]);

        $totalPages = ceil($totalCount / $perPage);

        $this->view('evaluations/index', [
            'evaluations' => $evaluations,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $totalCount,
                'total_pages' => $totalPages
            ],
            'client_search' => $clientSearch,
            'date_from' => $dateFrom,
            'date_to' => $dateTo
        ]);
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->store();
        }

        $userId = $this->getCurrentUserId();
        $clients = Client::findByUser($userId);
        $clientId = $_GET['client_id'] ?? '';
        $appointmentId = $_GET['appointment_id'] ?? '';
        
        // Se vem de um agendamento, pegar informações do agendamento
        $appointment = null;
        if ($appointmentId) {
            $appointment = Appointment::find($appointmentId);
            if ($appointment && $appointment->usuario_id == $userId) {
                $clientId = $appointment->cliente_id;
            } else {
                $appointmentId = ''; // Limpa se agendamento não é válido
            }
        }

        $this->view('evaluations/create', [
            'clients' => $clients,
            'selected_client_id' => $clientId,
            'appointment_id' => $appointmentId,
            'appointment' => $appointment,
            'csrf_token' => $this->generateCSRF()
        ]);
    }

    public function store()
    {
        $data = $this->sanitize($_POST);
        $csrfToken = $_POST['csrf_token'] ?? '';

        // Validate CSRF token
        if (!$this->validateCSRF($csrfToken)) {
            $this->redirectWithMessage('/evaluations/create', 'error', 'Token de segurança inválido');
            return;
        }

        // Validate required fields
        $required = ['cliente_id', 'data_avaliacao'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                $this->redirectWithMessage('/evaluations/create', 'error', 'Cliente e data da avaliação são obrigatórios');
                return;
            }
        }

        // Verify client belongs to current user
        $client = Client::find($data['cliente_id']);
        if (!$client || $client->usuario_id != $this->getCurrentUserId()) {
            $this->redirectWithMessage('/evaluations/create', 'error', 'Cliente inválido');
            return;
        }

        // Validate numeric fields
        $numericFields = [
            'peso', 'altura', 'percentual_gordura', 'massa_magra', 'massa_gorda', 'massa_muscular',
            'circunferencia_abdominal', 'circunferencia_quadril', 'perimetro_braco', 'perimetro_antebraco',
            'perimetro_coxa', 'perimetro_panturrilha', 'frequencia_cardiaca'
        ];
        foreach ($numericFields as $field) {
            if (!empty($data[$field]) && !is_numeric(str_replace(',', '.', $data[$field]))) {
                $this->redirectWithMessage('/evaluations/create', 'error', "Campo {$field} deve ser numérico");
                return;
            }
        }

        // Create evaluation
        $evaluation = new Evaluation();
        $evaluation->cliente_id = $data['cliente_id'];
        $evaluation->data_avaliacao = $data['data_avaliacao'];
        
        // Medidas básicas
        $evaluation->peso = $this->parseFloat($data['peso'] ?? null);
        $evaluation->altura = $this->parseFloat($data['altura'] ?? null);
        
        // Composição corporal
        $evaluation->percentual_gordura = $this->parseFloat($data['percentual_gordura'] ?? null);
        $evaluation->massa_magra = $this->parseFloat($data['massa_magra'] ?? null);
        $evaluation->massa_gorda = $this->parseFloat($data['massa_gorda'] ?? null);
        $evaluation->massa_muscular = $this->parseFloat($data['massa_muscular'] ?? null);
        
        // Circunferências e perímetros
        $evaluation->circunferencia_abdominal = $this->parseFloat($data['circunferencia_abdominal'] ?? null);
        $evaluation->circunferencia_quadril = $this->parseFloat($data['circunferencia_quadril'] ?? null);
        $evaluation->perimetro_braco = $this->parseFloat($data['perimetro_braco'] ?? null);
        $evaluation->perimetro_antebraco = $this->parseFloat($data['perimetro_antebraco'] ?? null);
        $evaluation->perimetro_coxa = $this->parseFloat($data['perimetro_coxa'] ?? null);
        $evaluation->perimetro_panturrilha = $this->parseFloat($data['perimetro_panturrilha'] ?? null);
        
        // Dados vitais
        $evaluation->pressao_arterial = $data['pressao_arterial'] ?? null;
        $evaluation->frequencia_cardiaca = !empty($data['frequencia_cardiaca']) ? intval($data['frequencia_cardiaca']) : null;
        
        // Testes físicos
        $evaluation->flexibilidade = $data['flexibilidade'] ?? null;
        $evaluation->resistencia = $data['resistencia'] ?? null;
        $evaluation->forca = $data['forca'] ?? null;
        
        // Anamnese e questionários
        $evaluation->anamnese_completa = $data['anamnese_completa'] ?? null;
        $evaluation->parq = $data['parq'] ?? null;
        $evaluation->aha = $data['aha'] ?? null;
        
        // Treino e observações
        $evaluation->treino_sugerido = $data['treino_sugerido'] ?? null;
        $evaluation->observacoes = $data['observacoes'] ?? null;
        
        $evaluation->usuario_id = $this->getCurrentUserId();

        // Upload de fotos
        try {
            if (isset($_FILES['foto_frontal']) && $_FILES['foto_frontal']['error'] === UPLOAD_ERR_OK) {
                $evaluation->foto_frontal = $this->uploadFile('foto_frontal', 'evaluations');
            }
            if (isset($_FILES['foto_lateral']) && $_FILES['foto_lateral']['error'] === UPLOAD_ERR_OK) {
                $evaluation->foto_lateral = $this->uploadFile('foto_lateral', 'evaluations');
            }
            if (isset($_FILES['foto_posterior']) && $_FILES['foto_posterior']['error'] === UPLOAD_ERR_OK) {
                $evaluation->foto_posterior = $this->uploadFile('foto_posterior', 'evaluations');
            }
        } catch (Exception $e) {
            $this->redirectWithMessage('/evaluations/create', 'error', 'Erro no upload das fotos: ' . $e->getMessage());
            return;
        }
        
        // Cálculos automáticos
        // Calculate IMC if height and weight are provided
        if ($evaluation->peso && $evaluation->altura) {
            $alturaMetros = $evaluation->altura / 100;
            $evaluation->imc = $evaluation->peso / ($alturaMetros * $alturaMetros);
        }
        
        // Calculate RCQ if abdominal and hip circumferences are provided
        if ($evaluation->circunferencia_abdominal && $evaluation->circunferencia_quadril) {
            $evaluation->rcq = $evaluation->circunferencia_abdominal / $evaluation->circunferencia_quadril;
        }

        if ($evaluation->save()) {
            // Se a avaliação foi criada a partir de um agendamento, marcar como realizado
            $appointmentId = $_POST['appointment_id'] ?? '';
            if ($appointmentId) {
                $appointment = Appointment::find($appointmentId);
                if ($appointment && $appointment->usuario_id == $this->getCurrentUserId()) {
                    $appointment->status = 'realizado';
                    $appointment->data_realizacao = date('Y-m-d H:i:s');
                    $appointment->save();
                }
            }
            
            $this->redirectWithMessage('/evaluations/' . $evaluation->id, 'success', 'Avaliação criada com sucesso!');
        } else {
            $this->redirectWithMessage('/evaluations/create', 'error', 'Erro ao criar avaliação. Tente novamente.');
        }
    }

    public function show()
    {
        $id = Router::getParam(0);
        $userId = $this->getCurrentUserId();

        $evaluation = Evaluation::find($id);
        if (!$evaluation || $evaluation->usuario_id != $userId) {
            $this->redirectWithMessage('/evaluations', 'error', 'Avaliação não encontrada');
            return;
        }

        $client = Client::find($evaluation->cliente_id);

        // Get previous evaluation for comparison
        $previousEvaluation = Evaluation::getPreviousEvaluation($evaluation->cliente_id, $evaluation->data_avaliacao);

        // Função helper para URLs das imagens
        $imageUrl = function($filename) {
            return $this->imageUrl($filename, 'evaluations');
        };
        
        $this->view('evaluations/show', [
            'evaluation' => $evaluation,
            'client' => $client,
            'previous_evaluation' => $previousEvaluation,
            'imageUrl' => $imageUrl,
            'csrf_token' => $this->generateCSRF()
        ]);
    }

    public function edit()
    {
        $id = Router::getParam(0);
        $userId = $this->getCurrentUserId();

        $evaluation = Evaluation::find($id);
        if (!$evaluation || $evaluation->usuario_id != $userId) {
            $this->redirectWithMessage('/evaluations', 'error', 'Avaliação não encontrada');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->update($evaluation);
        }

        $clients = Client::findByUser($userId);
        
        // Função helper para URLs das imagens
        $imageUrl = function($filename) {
            return $this->imageUrl($filename, 'evaluations');
        };

        $this->view('evaluations/edit', [
            'evaluation' => $evaluation,
            'clients' => $clients,
            'imageUrl' => $imageUrl,
            'csrf_token' => $this->generateCSRF()
        ]);
    }

    public function update($evaluation)
    {
        $data = $this->sanitize($_POST);
        $csrfToken = $_POST['csrf_token'] ?? '';

        // Validate CSRF token
        if (!$this->validateCSRF($csrfToken)) {
            $this->redirectWithMessage('/evaluations/' . $evaluation->id . '/edit', 'error', 'Token de segurança inválido');
            return;
        }

        // Validate required fields
        $required = ['cliente_id', 'data_avaliacao'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                $this->redirectWithMessage('/evaluations/' . $evaluation->id . '/edit', 'error', 'Cliente e data da avaliação são obrigatórios');
                return;
            }
        }

        // Validate numeric fields
        $numericFields = [
            'peso', 'altura', 'percentual_gordura', 'massa_magra', 'massa_gorda', 'massa_muscular',
            'circunferencia_abdominal', 'circunferencia_quadril', 'perimetro_braco', 'perimetro_antebraco',
            'perimetro_coxa', 'perimetro_panturrilha', 'frequencia_cardiaca'
        ];
        foreach ($numericFields as $field) {
            if (!empty($data[$field]) && !is_numeric(str_replace(',', '.', $data[$field]))) {
                $this->redirectWithMessage('/evaluations/' . $evaluation->id . '/edit', 'error', "Campo {$field} deve ser numérico");
                return;
            }
        }

        // Update evaluation - dados básicos
        $evaluation->cliente_id = $data['cliente_id'];
        $evaluation->data_avaliacao = $data['data_avaliacao'];
        
        // Medidas básicas
        $evaluation->peso = $this->parseFloat($data['peso'] ?? null);
        $evaluation->altura = $this->parseFloat($data['altura'] ?? null);
        
        // Composição corporal
        $evaluation->percentual_gordura = $this->parseFloat($data['percentual_gordura'] ?? null);
        $evaluation->massa_magra = $this->parseFloat($data['massa_magra'] ?? null);
        $evaluation->massa_gorda = $this->parseFloat($data['massa_gorda'] ?? null);
        $evaluation->massa_muscular = $this->parseFloat($data['massa_muscular'] ?? null);
        
        // Circunferências e perímetros
        $evaluation->circunferencia_abdominal = $this->parseFloat($data['circunferencia_abdominal'] ?? null);
        $evaluation->circunferencia_quadril = $this->parseFloat($data['circunferencia_quadril'] ?? null);
        $evaluation->perimetro_braco = $this->parseFloat($data['perimetro_braco'] ?? null);
        $evaluation->perimetro_antebraco = $this->parseFloat($data['perimetro_antebraco'] ?? null);
        $evaluation->perimetro_coxa = $this->parseFloat($data['perimetro_coxa'] ?? null);
        $evaluation->perimetro_panturrilha = $this->parseFloat($data['perimetro_panturrilha'] ?? null);
        
        // Dados vitais
        $evaluation->pressao_arterial = $data['pressao_arterial'] ?? null;
        $evaluation->frequencia_cardiaca = !empty($data['frequencia_cardiaca']) ? intval($data['frequencia_cardiaca']) : null;
        
        // Testes físicos
        $evaluation->flexibilidade = $data['flexibilidade'] ?? null;
        $evaluation->resistencia = $data['resistencia'] ?? null;
        $evaluation->forca = $data['forca'] ?? null;
        
        // Anamnese e questionários
        $evaluation->anamnese_completa = $data['anamnese_completa'] ?? null;
        $evaluation->parq = $data['parq'] ?? null;
        $evaluation->aha = $data['aha'] ?? null;
        
        // Treino e observações
        $evaluation->treino_sugerido = $data['treino_sugerido'] ?? null;
        $evaluation->observacoes = $data['observacoes'] ?? null;

        // Upload de fotos (se novas fotos foram enviadas)
        try {
            if (isset($_FILES['foto_frontal']) && $_FILES['foto_frontal']['error'] === UPLOAD_ERR_OK) {
                // Remover foto antiga se existir
                if ($evaluation->foto_frontal) {
                    // $evaluation->foto_frontal já inclui o subdiretório (ex.: "evaluations/arquivo.jpg")
                    $this->deleteFile($evaluation->foto_frontal);
                }
                $evaluation->foto_frontal = $this->uploadFile('foto_frontal', 'evaluations');
            }
            if (isset($_FILES['foto_lateral']) && $_FILES['foto_lateral']['error'] === UPLOAD_ERR_OK) {
                // Remover foto antiga se existir
                if ($evaluation->foto_lateral) {
                    $this->deleteFile($evaluation->foto_lateral);
                }
                $evaluation->foto_lateral = $this->uploadFile('foto_lateral', 'evaluations');
            }
            if (isset($_FILES['foto_posterior']) && $_FILES['foto_posterior']['error'] === UPLOAD_ERR_OK) {
                // Remover foto antiga se existir
                if ($evaluation->foto_posterior) {
                    $this->deleteFile($evaluation->foto_posterior);
                }
                $evaluation->foto_posterior = $this->uploadFile('foto_posterior', 'evaluations');
            }
        } catch (Exception $e) {
            $this->redirectWithMessage('/evaluations/' . $evaluation->id . '/edit', 'error', 'Erro no upload das fotos: ' . $e->getMessage());
            return;
        }

        // Recalculate RCQ if abdominal and hip circumferences are provided
        if ($evaluation->circunferencia_abdominal && $evaluation->circunferencia_quadril) {
            $evaluation->rcq = $evaluation->circunferencia_abdominal / $evaluation->circunferencia_quadril;
        }
        
        // Recalculate IMC if height and weight are provided
        if ($evaluation->peso && $evaluation->altura) {
            $alturaMetros = $evaluation->altura / 100;
            $evaluation->imc = $evaluation->peso / ($alturaMetros * $alturaMetros);
        }

        if ($evaluation->save()) {
            $this->redirectWithMessage('/evaluations/' . $evaluation->id, 'success', 'Avaliação atualizada com sucesso!');
        } else {
            $this->redirectWithMessage('/evaluations/' . $evaluation->id . '/edit', 'error', 'Erro ao atualizar avaliação');
        }
    }

    public function delete()
    {
        $id = Router::getParam(0);
        $userId = $this->getCurrentUserId();

        $evaluation = Evaluation::find($id);
        if (!$evaluation || $evaluation->usuario_id != $userId) {
            $this->redirectWithMessage('/evaluations', 'error', 'Avaliação não encontrada');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = $_POST['csrf_token'] ?? '';

            if (!$this->validateCSRF($csrfToken)) {
                $this->redirectWithMessage('/evaluations/' . $id, 'error', 'Token de segurança inválido');
                return;
            }

            if ($evaluation->delete()) {
                $this->redirectWithMessage('/evaluations', 'success', 'Avaliação excluída com sucesso!');
            } else {
                $this->redirectWithMessage('/evaluations/' . $id, 'error', 'Erro ao excluir avaliação');
            }
        }
    }
}
