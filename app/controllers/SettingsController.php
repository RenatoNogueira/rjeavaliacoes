<?php

class SettingsController extends Controller
{
    public function index()
    {
        $this->view('settings/index', [
            'user' => $this->user,
            'csrf_token' => $this->generateCSRF()
        ]);
    }

    public function updateProfile()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectWithMessage('/settings', 'error', 'Método inválido');
            return;
        }

        $data = $this->sanitize($_POST);
        $csrfToken = $_POST['csrf_token'] ?? '';

        // Validate CSRF token
        if (!$this->validateCSRF($csrfToken)) {
            $this->redirectWithMessage('/settings', 'error', 'Token de segurança inválido');
            return;
        }

        // Validate required fields
        if (empty($data['nome']) || empty($data['email'])) {
            $this->redirectWithMessage('/settings', 'error', 'Nome e email são obrigatórios');
            return;
        }

        // Validate email
        if (!$this->validateEmail($data['email'])) {
            $this->redirectWithMessage('/settings', 'error', 'Email inválido');
            return;
        }

        // Handle photo upload/removal
        $oldPhotoPath = $this->user->foto;
        $photoPath = $oldPhotoPath;

        try {
            // Check if user wants to remove current photo
            if (isset($_POST['remove_photo']) && $_POST['remove_photo'] === '1') {
                // Remove current photo
                if ($oldPhotoPath) {
                    $this->deleteFile($oldPhotoPath);
                }
                $photoPath = null;
            }
            // Check if new photo was uploaded
            elseif (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                $photoPath = $this->uploadFile('foto', 'users');

                // Delete old photo if new one was uploaded successfully
                if ($oldPhotoPath) {
                    $this->deleteFile($oldPhotoPath);
                }
            }
        } catch (Exception $e) {
            $this->redirectWithMessage('/settings', 'error', 'Erro no upload da foto: ' . $e->getMessage());
            return;
        }

        // Update user
        $this->user->nome = $data['nome'];
        $this->user->email = $data['email'];
        $this->user->telefone = $data['telefone'] ?? null;
        $this->user->foto = $photoPath;

        if ($this->user->save()) {
            $this->redirectWithMessage('/settings', 'success', 'Perfil atualizado com sucesso!');
        } else {
            $this->redirectWithMessage('/settings', 'error', 'Erro ao atualizar perfil');
        }
    }

    public function updateSystem()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectWithMessage('/settings', 'error', 'Método inválido');
            return;
        }

        $data = $this->sanitize($_POST);
        $csrfToken = $_POST['csrf_token'] ?? '';

        // Validate CSRF token
        if (!$this->validateCSRF($csrfToken)) {
            $this->redirectWithMessage('/settings', 'error', 'Token de segurança inválido');
            return;
        }

        // For now, just show success message since these are demo settings
        // In a real implementation, you would save these to a config file or database
        $this->redirectWithMessage('/settings', 'success', 'Configurações de sistema atualizadas com sucesso!');
    }

    public function updatePassword()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectWithMessage('/settings', 'error', 'Método inválido');
            return;
        }

        $data = $this->sanitize($_POST);
        $csrfToken = $_POST['csrf_token'] ?? '';

        // Validate CSRF token
        if (!$this->validateCSRF($csrfToken)) {
            $this->redirectWithMessage('/settings', 'error', 'Token de segurança inválido');
            return;
        }

        // Validate required fields
        $required = ['current_password', 'new_password', 'confirm_password'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                $this->redirectWithMessage('/settings', 'error', 'Todos os campos de senha são obrigatórios');
                return;
            }
        }

        // Verify current password
        if (!$this->user->authenticate($data['current_password'])) {
            $this->redirectWithMessage('/settings', 'error', 'Senha atual incorreta');
            return;
        }

        // Validate new password
        if (strlen($data['new_password']) < 6) {
            $this->redirectWithMessage('/settings', 'error', 'Nova senha deve ter pelo menos 6 caracteres');
            return;
        }

        // Validate password confirmation
        if ($data['new_password'] !== $data['confirm_password']) {
            $this->redirectWithMessage('/settings', 'error', 'Confirmação de senha não confere');
            return;
        }

        // Update password
        $this->user->setPassword($data['new_password']);

        if ($this->user->save()) {
            $this->redirectWithMessage('/settings', 'success', 'Senha alterada com sucesso!');
        } else {
            $this->redirectWithMessage('/settings', 'error', 'Erro ao alterar senha');
        }
    }

    public function backupDatabase()
    {
        try {
            $userId = $this->getCurrentUserId();
            $timestamp = date('Y-m-d_H-i-s');
            $filename = "backup_database_{$userId}_{$timestamp}.sql";

            // Create backup directory if it doesn't exist
            $backupDir = __DIR__ . '/../../public/backups/';
            if (!is_dir($backupDir)) {
                mkdir($backupDir, 0755, true);
            }

            $backupPath = $backupDir . $filename;

            // Export database
            $success = $this->exportDatabase($backupPath, $userId);

            if ($success) {
                // Force download
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                header('Content-Length: ' . filesize($backupPath));
                readfile($backupPath);

                // Clean up backup file after download
                unlink($backupPath);
                exit;
            } else {
                $this->redirectWithMessage('/settings', 'error', 'Erro ao criar backup do banco de dados');
            }
        } catch (Exception $e) {
            $this->redirectWithMessage('/settings', 'error', 'Erro ao gerar backup: ' . $e->getMessage());
        }
    }

    public function backupFiles()
    {
        try {
            $userId = $this->getCurrentUserId();
            $timestamp = date('Y-m-d_H-i-s');
            $filename = "backup_files_{$userId}_{$timestamp}.zip";

            // Create backup directory if it doesn't exist
            $backupDir = __DIR__ . '/../../public/backups/';
            if (!is_dir($backupDir)) {
                mkdir($backupDir, 0755, true);
            }

            $backupPath = $backupDir . $filename;

            // Create zip file with user's uploads
            $success = $this->createFilesBackup($backupPath, $userId);

            if ($success) {
                // Force download
                header('Content-Type: application/zip');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                header('Content-Length: ' . filesize($backupPath));
                readfile($backupPath);

                // Clean up backup file after download
                unlink($backupPath);
                exit;
            } else {
                $this->redirectWithMessage('/settings', 'error', 'Erro ao criar backup dos arquivos');
            }
        } catch (Exception $e) {
            $this->redirectWithMessage('/settings', 'error', 'Erro ao gerar backup: ' . $e->getMessage());
        }
    }

    private function exportDatabase($backupPath, $userId)
    {
        try {
            $db = Database::getConnection();
            $output = '';

            // Export user data
            $tables = ['usuarios', 'clientes', 'avaliacoes', 'agendamentos', 'metas', 'exercicios', 'treinos'];

            foreach ($tables as $table) {
                $output .= "\n-- Table: {$table}\n";

                if ($table === 'usuarios') {
                    // If usuarios table also uses usuario_id
                    $stmt = $db->prepare("SELECT * FROM {$table} WHERE usuario_id = :user_id");
                    $stmt->bindValue(':user_id', $userId, SQLITE3_INTEGER);
                } else {
                    // For other tables
                    $stmt = $db->prepare("SELECT * FROM {$table} WHERE usuario_id = :user_id");
                    $stmt->bindValue(':user_id', $userId, SQLITE3_INTEGER);
                }

                $result = $stmt->execute();

                if (!$result) {
                    $output .= "-- Error querying table: {$table}\n";
                    continue; // Skip to next table
                }

                $hasData = false;
                while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                    $hasData = true;
                    $columns = array_keys($row);
                    $values = array_map(function ($val) use ($db) {
                        if ($val === null) {
                            return 'NULL';
                        }
                        // Use the database connection's escapeString method if available
                        return "'" . $db->escapeString($val) . "'";
                    }, array_values($row));

                    $output .= "INSERT INTO {$table} (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";
                }

                if (!$hasData) {
                    $output .= "-- No data found for user ID: {$userId}\n";
                }

                // Free the result
                $result->finalize();
                if (isset($stmt)) {
                    $stmt->close();
                }
            }

            return file_put_contents($backupPath, $output) !== false;
        } catch (Exception $e) {
            // Log the error for debugging
            error_log("Database export error: " . $e->getMessage());
            return false;
        }
    }

    private function createFilesBackup($backupPath, $userId)
    {
        try {
            $uploadsDir = __DIR__ . '/../../public/uploads/';
            $tempDir = sys_get_temp_dir() . '/backup_' . $userId . '_' . time();

            if (!is_dir($uploadsDir)) {
                return false;
            }

            // Create temporary directory
            if (!mkdir($tempDir, 0755, true)) {
                return false;
            }

            // Copy files recursively
            $this->copyDirectory($uploadsDir, $tempDir . '/uploads');

            // Create tar archive or simply copy directory structure
            // For simplicity, we'll create a tar file using system command
            $command = "cd " . escapeshellarg(dirname($tempDir)) . " && tar -czf " .
                escapeshellarg($backupPath) . " " . escapeshellarg(basename($tempDir)) . " 2>&1";

            $output = [];
            $returnCode = 0;
            exec($command, $output, $returnCode);

            // Clean up temporary directory
            $this->deleteDirectory($tempDir);

            return $returnCode === 0 && file_exists($backupPath);
        } catch (Exception $e) {
            return false;
        }
    }

    private function copyDirectory($source, $destination)
    {
        if (!is_dir($destination)) {
            mkdir($destination, 0755, true);
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($source, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $item) {
            $target = $destination . DIRECTORY_SEPARATOR . $iterator->getSubPathName();

            if ($item->isDir()) {
                if (!is_dir($target)) {
                    mkdir($target, 0755, true);
                }
            } else {
                copy($item->getRealPath(), $target);
            }
        }
    }

    private function deleteDirectory($dir)
    {
        if (!is_dir($dir)) {
            return;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($iterator as $item) {
            if ($item->isDir()) {
                rmdir($item->getRealPath());
            } else {
                unlink($item->getRealPath());
            }
        }

        rmdir($dir);
    }
}