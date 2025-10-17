<?php

class AuthController extends Controller
{
    protected function requiresAuth()
    {
        return false; // Auth controller doesn't need authentication
    }

    public function login()
    {
        if ($this->isLoggedIn()) {
            $this->redirect('/dashboard');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->processLogin();
        }

        $this->view('auth/login', [
            'csrf_token' => $this->generateCSRF()
        ]);
    }

    private function processLogin()
    {
        $username = $this->sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $csrfToken = $_POST['csrf_token'] ?? '';

        // Validate CSRF token
        if (!$this->validateCSRF($csrfToken)) {
            $this->view('auth/login', [
                'error' => 'Token de segurança inválido',
                'csrf_token' => $this->generateCSRF()
            ]);
            return;
        }

        // Validate input
        if (empty($username) || empty($password)) {
            $this->view('auth/login', [
                'error' => 'Usuário e senha são obrigatórios',
                'csrf_token' => $this->generateCSRF()
            ]);
            return;
        }

        // Find user
        $user = User::findByUsername($username);
        
        if (!$user || !$user->authenticate($password)) {
            $this->view('auth/login', [
                'error' => 'Usuário ou senha inválidos',
                'csrf_token' => $this->generateCSRF()
            ]);
            return;
        }

        // Login successful
        $this->performLogin($user);
        $this->redirect('/dashboard');
    }

    public function logout()
    {
        $this->performLogout();
        $this->redirectWithMessage('/auth/login', 'success', 'Logout realizado com sucesso');
    }

    public function register()
    {
        if ($this->isLoggedIn()) {
            $this->redirect('/dashboard');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->processRegister();
        }

        $this->view('auth/register', [
            'csrf_token' => $this->generateCSRF()
        ]);
    }

    private function processRegister()
    {
        $data = $this->sanitize($_POST);
        $csrfToken = $_POST['csrf_token'] ?? '';

        // Validate CSRF token
        if (!$this->validateCSRF($csrfToken)) {
            $this->view('auth/register', [
                'error' => 'Token de segurança inválido',
                'csrf_token' => $this->generateCSRF(),
                'old_data' => $data
            ]);
            return;
        }

        // Validate required fields
        $required = ['username', 'password', 'confirm_password', 'nome', 'email'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                $this->view('auth/register', [
                    'error' => 'Todos os campos obrigatórios devem ser preenchidos',
                    'csrf_token' => $this->generateCSRF(),
                    'old_data' => $data
                ]);
                return;
            }
        }

        // Validate password confirmation
        if ($data['password'] !== $_POST['confirm_password']) {
            $this->view('auth/register', [
                'error' => 'As senhas não coincidem',
                'csrf_token' => $this->generateCSRF(),
                'old_data' => $data
            ]);
            return;
        }

        // Validate email
        if (!$this->validateEmail($data['email'])) {
            $this->view('auth/register', [
                'error' => 'Email inválido',
                'csrf_token' => $this->generateCSRF(),
                'old_data' => $data
            ]);
            return;
        }

        // Check if username already exists
        if (User::findByUsername($data['username'])) {
            $this->view('auth/register', [
                'error' => 'Nome de usuário já existe',
                'csrf_token' => $this->generateCSRF(),
                'old_data' => $data
            ]);
            return;
        }

        // Handle photo upload
        $photoPath = null;
        try {
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                $photoPath = $this->uploadFile('foto', 'users');
            }
        } catch (Exception $e) {
            $this->view('auth/register', [
                'error' => 'Erro no upload da foto: ' . $e->getMessage(),
                'csrf_token' => $this->generateCSRF(),
                'old_data' => $data
            ]);
            return;
        }

        // Create new user
        $user = new User();
        $user->username = $data['username'];
        $user->setPassword($data['password']);
        $user->nome = $data['nome'];
        $user->email = $data['email'];
        $user->telefone = $data['telefone'] ?? null;
        $user->foto = $photoPath;
        $user->especialidade = $data['especialidade'] ?? null;

        if ($user->save()) {
            $this->redirectWithMessage('/auth/login', 'success', 'Usuário registrado com sucesso! Faça login para continuar.');
        } else {
            // Delete uploaded photo if user creation failed
            if ($photoPath) {
                $this->deleteFile($photoPath);
            }
            
            $this->view('auth/register', [
                'error' => 'Erro ao criar usuário. Tente novamente.',
                'csrf_token' => $this->generateCSRF(),
                'old_data' => $data
            ]);
        }
    }
}