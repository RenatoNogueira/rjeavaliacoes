<?php

class AppointmentController extends Controller
{
    public function index()
    {
        $userId = $this->getCurrentUserId();
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';
        $dateFrom = $_GET['date_from'] ?? '';
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 10;

        $offset = ($page - 1) * $perPage;
        $appointments = Appointment::getWithFilters([
            'usuario_id' => $userId,
            'search' => $search,
            'status' => $status,
            'data_inicio' => $dateFrom,
        ], $perPage, $offset);

        // Get total count for pagination
        $totalCount = Appointment::getTotalCount([
            'usuario_id' => $userId,
            'search' => $search,
            'status' => $status,
            'data_inicio' => $dateFrom,
        ]);

        $totalPages = ceil($totalCount / $perPage);
        
        $stats = Appointment::getStatsByUser($userId);

        $this->view('appointments/index', [
            'appointments' => $appointments,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $totalCount,
                'total_pages' => $totalPages
            ],
            'search' => $search,
            'status' => $status,
            'date_from' => $dateFrom,
            'stats' => $stats,
            'csrf_token' => $this->generateCSRF()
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

        $this->view('appointments/create', [
            'clients' => $clients,
            'selected_client_id' => $clientId,
            'csrf_token' => $this->generateCSRF()
        ]);
    }

    public function store()
    {
        $data = $this->sanitize($_POST);
        $csrfToken = $_POST['csrf_token'] ?? '';

        // Validate CSRF token
        if (!$this->validateCSRF($csrfToken)) {
            $this->redirectWithMessage('/appointments/create', 'error', 'Token de segurança inválido');
            return;
        }

        // Validate required fields
        $required = ['cliente_id', 'data_agendamento', 'tipo'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                $this->redirectWithMessage('/appointments/create', 'error', 'Todos os campos obrigatórios devem ser preenchidos');
                return;
            }
        }

        // Verify client belongs to current user
        $client = Client::find($data['cliente_id']);
        if (!$client || $client->usuario_id != $this->getCurrentUserId()) {
            $this->redirectWithMessage('/appointments/create', 'error', 'Cliente inválido');
            return;
        }

        // Validate appointment date is not in the past
        if (strtotime($data['data_agendamento']) < time()) {
            $this->redirectWithMessage('/appointments/create', 'error', 'Data do agendamento não pode ser no passado');
            return;
        }

        // Create appointment
        $appointment = new Appointment();
        $appointment->cliente_id = $data['cliente_id'];
        $appointment->data_agendamento = $data['data_agendamento'];
        $appointment->tipo = $data['tipo'];
        $appointment->observacoes = $data['observacoes'] ?? null;
        $appointment->status = 'agendado';
        $appointment->usuario_id = $this->getCurrentUserId();

        if ($appointment->save()) {
            $this->redirectWithMessage('/appointments/' . $appointment->id, 'success', 'Agendamento criado com sucesso!');
        } else {
            $this->redirectWithMessage('/appointments/create', 'error', 'Erro ao criar agendamento. Tente novamente.');
        }
    }

    public function show()
    {
        $id = Router::getParam(0);
        $userId = $this->getCurrentUserId();

        $appointment = Appointment::find($id);
        if (!$appointment || $appointment->usuario_id != $userId) {
            $this->redirectWithMessage('/appointments', 'error', 'Agendamento não encontrado');
            return;
        }

        $client = Client::find($appointment->cliente_id);

        $this->view('appointments/show', [
            'appointment' => $appointment,
            'client' => $client,
            'csrf_token' => $this->generateCSRF()
        ]);
    }

    public function edit()
    {
        $id = Router::getParam(0);
        $userId = $this->getCurrentUserId();

        $appointment = Appointment::find($id);
        if (!$appointment || $appointment->usuario_id != $userId) {
            $this->redirectWithMessage('/appointments', 'error', 'Agendamento não encontrado');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->update($appointment);
        }

        $clients = Client::findByUser($userId);

        $this->view('appointments/edit', [
            'appointment' => $appointment,
            'clients' => $clients,
            'csrf_token' => $this->generateCSRF()
        ]);
    }

    public function update($appointment)
    {
        $data = $this->sanitize($_POST);
        $csrfToken = $_POST['csrf_token'] ?? '';

        // Validate CSRF token
        if (!$this->validateCSRF($csrfToken)) {
            $this->redirectWithMessage('/appointments/' . $appointment->id . '/edit', 'error', 'Token de segurança inválido');
            return;
        }

        // Validate required fields
        $required = ['cliente_id', 'data_agendamento', 'tipo'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                $this->redirectWithMessage('/appointments/' . $appointment->id . '/edit', 'error', 'Todos os campos obrigatórios devem ser preenchidos');
                return;
            }
        }

        // Update appointment
        $appointment->cliente_id = $data['cliente_id'];
        $appointment->data_agendamento = $data['data_agendamento'];
        $appointment->tipo = $data['tipo'];
        $appointment->observacoes = $data['observacoes'] ?? null;

        if ($appointment->save()) {
            $this->redirectWithMessage('/appointments/' . $appointment->id, 'success', 'Agendamento atualizado com sucesso!');
        } else {
            $this->redirectWithMessage('/appointments/' . $appointment->id . '/edit', 'error', 'Erro ao atualizar agendamento');
        }
    }

    public function confirm()
    {
        $id = Router::getParam(0);
        $this->updateStatus($id, 'confirmado', 'Agendamento confirmado com sucesso!');
    }

    public function cancel()
    {
        $id = Router::getParam(0);
        $this->updateStatus($id, 'cancelado', 'Agendamento cancelado com sucesso!');
    }

    public function complete()
    {
        $id = Router::getParam(0);
        $this->updateStatus($id, 'realizado', 'Agendamento marcado como realizado!');
    }

    public function createEvaluation()
    {
        $id = Router::getParam(0);
        $userId = $this->getCurrentUserId();
        
        $appointment = Appointment::find($id);
        if (!$appointment || $appointment->usuario_id != $userId) {
            $this->redirectWithMessage('/appointments', 'error', 'Agendamento não encontrado');
            return;
        }
        
        // Verificar se agendamento está confirmado
        if ($appointment->status !== 'confirmado') {
            $this->redirectWithMessage('/appointments', 'error', 'Apenas agendamentos confirmados podem gerar avaliações');
            return;
        }
        
        // Redirecionar para criar avaliação com o cliente pré-selecionado
        $this->redirect('/evaluations/create?client_id=' . $appointment->cliente_id . '&appointment_id=' . $id);
    }

    private function updateStatus($id, $status, $successMessage)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectWithMessage('/appointments', 'error', 'Método inválido');
            return;
        }

        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!$this->validateCSRF($csrfToken)) {
            $this->redirectWithMessage('/appointments', 'error', 'Token de segurança inválido');
            return;
        }

        $userId = $this->getCurrentUserId();
        $appointment = Appointment::find($id);
        
        if (!$appointment || $appointment->usuario_id != $userId) {
            $this->redirectWithMessage('/appointments', 'error', 'Agendamento não encontrado');
            return;
        }

        $appointment->status = $status;
        if ($status === 'realizado') {
            $appointment->data_realizacao = date('Y-m-d H:i:s');
        }

        if ($appointment->save()) {
            $this->redirectWithMessage('/appointments', 'success', $successMessage);
        } else {
            $this->redirectWithMessage('/appointments', 'error', 'Erro ao atualizar status do agendamento');
        }
    }

    public function delete()
    {
        $id = Router::getParam(0);
        $userId = $this->getCurrentUserId();

        $appointment = Appointment::find($id);
        if (!$appointment || $appointment->usuario_id != $userId) {
            $this->redirectWithMessage('/appointments', 'error', 'Agendamento não encontrado');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = $_POST['csrf_token'] ?? '';

            if (!$this->validateCSRF($csrfToken)) {
                $this->redirectWithMessage('/appointments/' . $id, 'error', 'Token de segurança inválido');
                return;
            }

            if ($appointment->delete()) {
                $this->redirectWithMessage('/appointments', 'success', 'Agendamento excluído com sucesso!');
            } else {
                $this->redirectWithMessage('/appointments/' . $id, 'error', 'Erro ao excluir agendamento');
            }
        }
    }
}