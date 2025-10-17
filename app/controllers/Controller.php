<?php

abstract class Controller
{
    protected $user;
    protected $viewData = [];

    public function __construct()
    {
        // Start session only if not already active
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->checkAuth();
    }

    protected function checkAuth()
    {
        if ($this->requiresAuth() && !$this->isLoggedIn()) {
            $this->redirect('/auth/login');
            exit;
        }

        if ($this->isLoggedIn()) {
            $this->user = User::find($_SESSION['user_id']);
        }
    }

    protected function requiresAuth()
    {
        return true; // Override in controllers that don't need auth
    }

    protected function isLoggedIn()
    {
        return isset($_SESSION['user_id']) && $_SESSION['user_id'];
    }

    protected function getCurrentUserId()
    {
        return $_SESSION['user_id'] ?? null;
    }

    protected function performLogin($user)
    {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['username'] = $user->username;
    }

    protected function performLogout()
    {
        session_unset();
        session_destroy();
    }

    protected function redirect($url)
    {
        $fullUrl = Router::url($url);
        header("Location: $fullUrl");
        exit;
    }

    protected function redirectWithMessage($url, $type, $message)
    {
        $_SESSION['flash_message'] = [
            'type' => $type,
            'message' => $message
        ];
        $this->redirect($url);
    }

    protected function getFlashMessage()
    {
        if (isset($_SESSION['flash_message'])) {
            $message = $_SESSION['flash_message'];
            unset($_SESSION['flash_message']);
            return $message;
        }
        return null;
    }

    protected function view($template, $data = [], $layout = 'layouts/app')
    {
        $this->viewData = array_merge($this->viewData, $data);
        $this->viewData['user'] = $this->user;
        $this->viewData['flash_message'] = $this->getFlashMessage();

        // Start output buffering to capture the view content
        ob_start();

        $viewFile = __DIR__ . '/../views/' . $template . '.php';

        if (file_exists($viewFile)) {
            extract($this->viewData);
            include $viewFile;
            $content = ob_get_clean();

            // If a layout is specified, wrap the content in it
            if ($layout) {
                $this->viewData['content'] = $content;
                extract($this->viewData);
                include __DIR__ . '/../views/' . $layout . '.php';
            } else {
                echo $content;
            }
        } else {
            ob_end_clean();
            throw new Exception("View file not found: $viewFile");
        }
    }

    protected function json($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function validateCSRF($token)
    {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    protected function generateCSRF()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function uploadFile($fileField, $subDir = '', $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'])
    {
        if (!isset($_FILES[$fileField]) || $_FILES[$fileField]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $file = $_FILES[$fileField];

        // Check file size (5MB max)
        if ($file['size'] > 5 * 1024 * 1024) {
            throw new Exception('File too large (max 5MB)');
        }

        // Check file type
        $mime = $this->getMimeType($file['tmp_name'], $file['name']);

        if (!in_array($mime, $allowedTypes)) {
            throw new Exception('Invalid file type');
        }

        // Create upload directory
        $uploadDir = __DIR__ . '/../../public/uploads/' . $subDir;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Generate unique filename
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $ext;
        $filepath = $uploadDir . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return ($subDir ? $subDir . '/' : '') . $filename;
        }

        throw new Exception('Failed to upload file');
    }

    protected function deleteFile($filepath)
    {
        if ($filepath) {
            $fullPath = __DIR__ . '/../../public/uploads/' . $filepath;
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        }
    }

    private function getMimeType($filepath, $filename)
    {
        // Try to use finfo if available
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $filepath);
            finfo_close($finfo);
            if ($mime) {
                return $mime;
            }
        }

        // Fallback to extension-based detection
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'txt' => 'text/plain'
        ];

        return isset($mimeTypes[$ext]) ? $mimeTypes[$ext] : 'application/octet-stream';
    }

    protected function sanitize($data)
    {
        if (is_array($data)) {
            return array_map([$this, 'sanitize'], $data);
        }
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    protected function validateEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    protected function validatePhone($phone)
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        return strlen($phone) >= 10 && strlen($phone) <= 11;
    }

    protected function formatDate($date)
    {
        if (empty($date)) return '';
        return date('d/m/Y', strtotime($date));
    }

    protected function formatDateTime($datetime)
    {
        if (empty($datetime)) return '';
        return date('d/m/Y H:i', strtotime($datetime));
    }

    protected function formatNumber($number, $decimals = 2)
    {
        return number_format($number, $decimals, ',', '.');
    }

    protected function formatPortugueseDate($date)
    {
        $months = [
            1 => 'Janeiro',
            2 => 'Fevereiro',
            3 => 'Março',
            4 => 'Abril',
            5 => 'Maio',
            6 => 'Junho',
            7 => 'Julho',
            8 => 'Agosto',
            9 => 'Setembro',
            10 => 'Outubro',
            11 => 'Novembro',
            12 => 'Dezembro'
        ];

        $weekdays = [
            0 => 'Domingo',
            1 => 'Segunda-feira',
            2 => 'Terça-feira',
            3 => 'Quarta-feira',
            4 => 'Quinta-feira',
            5 => 'Sexta-feira',
            6 => 'Sábado'
        ];

        $day = $date->format('d');
        $month = $months[(int)$date->format('m')];
        $year = $date->format('Y');
        $weekday = $weekdays[(int)$date->format('w')];

        return $weekday . ', ' . $day . ' de ' . $month . ' de ' . $year;
    }

    protected function parseFloat($value)
    {
        if (empty($value)) {
            return null;
        }

        // Replace comma with dot for decimal separator
        $value = str_replace(',', '.', $value);

        // Remove any non-numeric characters except dot
        $value = preg_replace('/[^0-9.]/', '', $value);

        return is_numeric($value) ? (float) $value : null;
    }

    protected function imageUrl($filename, $subDir = '')
    {
        if (empty($filename)) {
            return null;
        }
        
        // Se o filename já contém o subdiretório, usá-lo diretamente
        if ($subDir && strpos($filename, $subDir . '/') === 0) {
            return '/DRM/public/uploads/' . htmlspecialchars($filename);
        }
        
        // Caso contrário, adicionar o subdiretório
        $path = $subDir ? $subDir . '/' . $filename : $filename;
        return '/DRM/public/uploads/' . htmlspecialchars($path);
    }
}
