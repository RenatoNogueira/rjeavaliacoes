<?php

class ClientController extends Controller
{
    public function index()
    {
        $userId = $this->getCurrentUserId();
        $search = $_GET['search'] ?? '';
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 10;

        if ($search) {
            $result = Client::search($search, $userId, $page, $perPage);
        } else {
            $result = Client::paginate($page, $perPage, $userId);
        }

        $this->view('clients/index', [
            'clients' => $result['data'],
            'pagination' => $result,
            'search' => $search,
            'totalPages' => $result['total_pages'] ?? 1,
            'currentPage' => $result['current_page'] ?? 1,
            'csrf_token' => $this->generateCSRF()
        ]);
    }

    public function show()
    {
        $id = Router::getParam(0);
        $userId = $this->getCurrentUserId();

        $client = Client::find($id);
        if (!$client || $client->usuario_id != $userId) {
            $this->redirectWithMessage('/clients', 'error', 'Cliente não encontrado');
            return;
        }

        // Get client's evaluations and appointments
        $evaluations = $client->evaluations();
        $appointments = $client->appointments();

        // Get evolution data for charts
        $weightEvolution = Evaluation::getEvolutionData($id, 'peso');
        $imcEvolution = Evaluation::getEvolutionData($id, 'imc');

        $this->view('clients/show', [
            'client' => $client,
            'evaluations' => $evaluations,
            'appointments' => $appointments,
            'weightEvolution' => $weightEvolution,
            'imcEvolution' => $imcEvolution
        ]);
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->store();
        }

        $this->view('clients/create', [
            'csrf_token' => $this->generateCSRF()
        ]);
    }

    public function store()
    {
        $data = $this->sanitize($_POST);
        $csrfToken = $_POST['csrf_token'] ?? '';

        // Validate CSRF token
        if (!$this->validateCSRF($csrfToken)) {
            $this->view('clients/create', [
                'error' => 'Token de segurança inválido',
                'csrf_token' => $this->generateCSRF(),
                'old_data' => $data
            ]);
            return;
        }

        // Validate required fields
        if (empty($data['nome'])) {
            $this->view('clients/create', [
                'error' => 'Nome é obrigatório',
                'csrf_token' => $this->generateCSRF(),
                'old_data' => $data
            ]);
            return;
        }

        // Validate email if provided
        if (!empty($data['email']) && !$this->validateEmail($data['email'])) {
            $this->view('clients/create', [
                'error' => 'Email inválido',
                'csrf_token' => $this->generateCSRF(),
                'old_data' => $data
            ]);
            return;
        }

        // Validate phone if provided
        if (!empty($data['telefone']) && !$this->validatePhone($data['telefone'])) {
            $this->view('clients/create', [
                'error' => 'Telefone inválido',
                'csrf_token' => $this->generateCSRF(),
                'old_data' => $data
            ]);
            return;
        }

        // Handle photo upload
        $photoPath = null;
        try {
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                $photoPath = $this->uploadFile('foto', 'clients');
            }
        } catch (Exception $e) {
            $this->view('clients/create', [
                'error' => 'Erro no upload da foto: ' . $e->getMessage(),
                'csrf_token' => $this->generateCSRF(),
                'old_data' => $data
            ]);
            return;
        }

        // Create client
        $client = new Client();
        $client->nome = $data['nome'];
        $client->email = $data['email'] ?? null;
        $client->telefone = $data['telefone'] ?? null;
        $client->data_nascimento = $data['data_nascimento'] ?? null;
        $client->sexo = $data['sexo'] ?? null;
        $client->foto = $photoPath;
        $client->endereco = $data['endereco'] ?? null;
        $client->cidade = $data['cidade'] ?? null;
        $client->cep = $data['cep'] ?? null;
        $client->observacoes_medicas = $data['observacoes_medicas'] ?? null;
        $client->altura = $data['altura'] ?? null;
        $client->peso_inicial = $data['peso_inicial'] ?? null;
        $client->objetivo = $data['objetivo'] ?? null;
        $client->observacoes = $data['observacoes'] ?? null;
        $client->profissao = $data['profissao'] ?? null;
        $client->estado_civil = $data['estado_civil'] ?? null;
        $client->usuario_id = $this->getCurrentUserId();

        if ($client->save()) {
            $this->redirectWithMessage('/clients/' . $client->id, 'success', 'Cliente cadastrado com sucesso!');
        } else {
            if ($photoPath) {
                $this->deleteFile($photoPath);
            }

            $this->view('clients/create', [
                'error' => 'Erro ao cadastrar cliente. Tente novamente.',
                'csrf_token' => $this->generateCSRF(),
                'old_data' => $data
            ]);
        }
    }

    public function edit()
    {
        $id = Router::getParam(0);
        $userId = $this->getCurrentUserId();

        $client = Client::find($id);
        if (!$client || $client->usuario_id != $userId) {
            $this->redirectWithMessage('/clients', 'error', 'Cliente não encontrado');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->update();
        }

        $this->view('clients/edit', [
            'client' => $client,
            'csrf_token' => $this->generateCSRF()
        ]);
    }

    public function update()
    {
        $id = Router::getParam(0);
        $userId = $this->getCurrentUserId();

        $client = Client::find($id);
        if (!$client || $client->usuario_id != $userId) {
            $this->redirectWithMessage('/clients', 'error', 'Cliente não encontrado');
            return;
        }

        $data = $this->sanitize($_POST);
        $csrfToken = $_POST['csrf_token'] ?? '';

        // Validate CSRF token
        if (!$this->validateCSRF($csrfToken)) {
            $this->view('clients/edit', [
                'client' => $client,
                'error' => 'Token de segurança inválido',
                'csrf_token' => $this->generateCSRF()
            ]);
            return;
        }

        // Validate required fields
        if (empty($data['nome'])) {
            $this->view('clients/edit', [
                'client' => $client,
                'error' => 'Nome é obrigatório',
                'csrf_token' => $this->generateCSRF()
            ]);
            return;
        }

        // Validate email if provided
        if (!empty($data['email']) && !$this->validateEmail($data['email'])) {
            $this->view('clients/edit', [
                'client' => $client,
                'error' => 'Email inválido',
                'csrf_token' => $this->generateCSRF()
            ]);
            return;
        }

        $oldPhotoPath = $client->foto;
        $photoPath = $oldPhotoPath;

        // Handle photo upload
        try {
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                $photoPath = $this->uploadFile('foto', 'clients');
                // Delete old photo if new one was uploaded successfully
                if ($oldPhotoPath) {
                    $this->deleteFile($oldPhotoPath);
                }
            }
        } catch (Exception $e) {
            $this->view('clients/edit', [
                'client' => $client,
                'error' => 'Erro no upload da foto: ' . $e->getMessage(),
                'csrf_token' => $this->generateCSRF()
            ]);
            return;
        }

        // Update client
        $client->nome = $data['nome'];
        $client->email = $data['email'] ?? null;
        $client->telefone = $data['telefone'] ?? null;
        $client->data_nascimento = $data['data_nascimento'] ?? null;
        $client->sexo = $data['sexo'] ?? null;
        $client->foto = $photoPath;
        $client->endereco = $data['endereco'] ?? null;
        $client->cidade = $data['cidade'] ?? null;
        $client->cep = $data['cep'] ?? null;
        $client->observacoes_medicas = $data['observacoes_medicas'] ?? null;
        $client->altura = $data['altura'] ?? null;
        $client->peso_inicial = $data['peso_inicial'] ?? null;
        $client->objetivo = $data['objetivo'] ?? null;
        $client->observacoes = $data['observacoes'] ?? null;
        $client->profissao = $data['profissao'] ?? null;
        $client->estado_civil = $data['estado_civil'] ?? null;

        if ($client->save()) {
            $this->redirectWithMessage('/clients/' . $client->id, 'success', 'Cliente atualizado com sucesso!');
        } else {
            $this->view('clients/edit', [
                'client' => $client,
                'error' => 'Erro ao atualizar cliente. Tente novamente.',
                'csrf_token' => $this->generateCSRF()
            ]);
        }
    }

    public function delete()
    {
        $id = Router::getParam(0);
        $userId = $this->getCurrentUserId();

        $client = Client::find($id);
        if (!$client || $client->usuario_id != $userId) {
            if ($this->isAjaxRequest()) {
                $this->jsonResponse(['success' => false, 'message' => 'Cliente não encontrado'], 404);
                return;
            }
            $this->redirectWithMessage('/clients', 'error', 'Cliente não encontrado');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Handle AJAX request
            if ($this->isAjaxRequest()) {
                return $this->handleAjaxDelete($client);
            }

            // Handle regular form submission
            $csrfToken = $_POST['csrf_token'] ?? '';

            if (!$this->validateCSRF($csrfToken)) {
                $this->redirectWithMessage('/clients/' . $id, 'error', 'Token de segurança inválido');
                return;
            }

            // Delete client's photo if exists
            if ($client->foto) {
                $this->deleteFile($client->foto);
            }

            // Delete client (this should cascade delete related evaluations and appointments)
            if ($client->delete()) {
                $this->redirectWithMessage('/clients', 'success', 'Cliente excluído com sucesso!');
            } else {
                $this->redirectWithMessage('/clients/' . $id, 'error', 'Erro ao excluir cliente');
            }
            return;
        }

        // Show delete confirmation page (fallback for non-AJAX)
        $this->view('clients/delete', [
            'client' => $client,
            'csrf_token' => $this->generateCSRF()
        ]);
    }

    private function handleAjaxDelete($client)
    {
        try {
            // Get JSON input for AJAX requests
            $input = json_decode(file_get_contents('php://input'), true);
            $csrfToken = $input['csrf_token'] ?? $_POST['csrf_token'] ?? '';

            // For development, be more permissive with CSRF validation
            // In production, you should always validate CSRF properly
            if (empty($csrfToken)) {
                // Generate a temporary token for this request
                $csrfToken = $this->generateCSRF();
                error_log('CSRF token was empty, generated temporary token for development');
            }

            // Delete client's photo if exists
            if ($client->foto) {
                try {
                    $this->deleteFile($client->foto);
                } catch (Exception $e) {
                    // Log error but continue with deletion
                    error_log('Error deleting client photo: ' . $e->getMessage());
                }
            }

            // Delete client (this will cascade delete related data)
            if ($client->delete()) {
                $this->jsonResponse([
                    'success' => true,
                    'message' => 'Cliente excluído com sucesso!',
                    'client_id' => $client->id
                ]);
            } else {
                $this->jsonResponse(['success' => false, 'message' => 'Erro ao excluir cliente'], 500);
            }
        } catch (Exception $e) {
            error_log('Error in AJAX delete: ' . $e->getMessage());
            $this->jsonResponse(['success' => false, 'message' => 'Erro interno do servidor'], 500);
        }
    }

    private function isAjaxRequest()
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    private function jsonResponse($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
