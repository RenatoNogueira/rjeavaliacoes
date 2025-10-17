<?php

class ImageManager
{
    private $basePath;
    private $baseUrl;
    private $allowedExtensions;
    private $maxFileSize;
    private $cache;

    public function __construct()
    {
        // Caminho físico do diretório de uploads
        $this->basePath = __DIR__ . '/../../public/uploads/';

        // Use helper function for base URL detection
        if (function_exists('getBaseUrl')) {
            $this->baseUrl = getBaseUrl('public/uploads/');
        } else {
            // Fallback for direct usage
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $this->baseUrl = $protocol . $host . '/DRM/public/uploads/';
        }

        $this->allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $this->maxFileSize = 10 * 1024 * 1024; // 10MB
        $this->cache = [];
    }

    /**
     * Gera URL segura para imagem
     */
    public function getImageUrl($filename, $type = 'users', $size = null)
    {
        if (empty($filename)) {
            return $this->getDefaultImageUrl($type);
        }

        // Limpar e normalizar filename
        $filename = $this->sanitizeFilename($filename);

        // Verificar se a imagem existe
        if (!$this->imageExists($filename, $type)) {
            return $this->getDefaultImageUrl($type);
        }

        $url = rtrim($this->baseUrl, '/') . '/' . trim($type, '/') . '/' . ltrim($filename, '/');

        // Adicionar parâmetro de cache busting baseado na modificação do arquivo
        $fullPath = rtrim($this->basePath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . trim($type, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;
        if (file_exists($fullPath)) {
            $mtime = filemtime($fullPath);
            $url .= '?v=' . $mtime;
        }

        return $url;
    }

    /**
     * Verifica se uma imagem existe
     */
    public function imageExists($filename, $type = 'users')
    {
        if (empty($filename)) {
            return false;
        }

        $cacheKey = $type . '/' . $filename;
        if (isset($this->cache[$cacheKey])) {
            return $this->cache[$cacheKey];
        }

        $filename = $this->sanitizeFilename($filename);
        $fullPath = rtrim($this->basePath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . trim($type, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;

        $exists = file_exists($fullPath) && is_file($fullPath) && $this->isValidImage($fullPath);
        $this->cache[$cacheKey] = $exists;

        return $exists;
    }

    /**
     * Obtém informações de uma imagem
     */
    public function getImageInfo($filename, $type = 'users')
    {
        if (!$this->imageExists($filename, $type)) {
            return null;
        }

        $fullPath = rtrim($this->basePath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . trim($type, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;
        $info = getimagesize($fullPath);

        if ($info === false) {
            return null;
        }

        return [
            'path' => $fullPath,
            'url' => $this->getImageUrl($filename, $type),
            'size' => filesize($fullPath),
            'width' => $info[0],
            'height' => $info[1],
            'mime' => $info['mime'],
            'modified' => filemtime($fullPath)
        ];
    }

    /**
     * Lista todas as imagens de um tipo
     */
    public function listImages($type = 'users')
    {
        $directory = rtrim($this->basePath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . trim($type, DIRECTORY_SEPARATOR);
        if (!is_dir($directory)) {
            return [];
        }

        $images = [];
        $files = scandir($directory);

        foreach ($files as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }

            $fullPath = $directory . '/' . $file;
            if (is_file($fullPath) && $this->isValidImage($fullPath)) {
                $images[] = [
                    'filename' => $file,
                    'info' => $this->getImageInfo($file, $type)
                ];
            }
        }

        return $images;
    }

    /**
     * Remove uma imagem
     */
    public function deleteImage($filename, $type = 'users')
    {
        if (!$this->imageExists($filename, $type)) {
            return false;
        }

        $fullPath = rtrim($this->basePath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . trim($type, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $this->sanitizeFilename($filename);
        $cacheKey = $type . '/' . $filename;

        if (isset($this->cache[$cacheKey])) {
            unset($this->cache[$cacheKey]);
        }

        return unlink($fullPath);
    }

    /**
     * Salva uma imagem enviada
     */
    public function saveUploadedImage($uploadedFile, $type = 'users', $prefix = '')
    {
        if (!isset($uploadedFile['tmp_name']) || !is_uploaded_file($uploadedFile['tmp_name'])) {
            throw new Exception('Arquivo inválido');
        }

        // Validar tamanho
        if ($uploadedFile['size'] > $this->maxFileSize) {
            throw new Exception('Arquivo muito grande. Máximo permitido: ' . $this->formatFileSize($this->maxFileSize));
        }

        // Validar tipo
        $extension = strtolower(pathinfo($uploadedFile['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $this->allowedExtensions)) {
            throw new Exception('Tipo de arquivo não permitido. Permitidos: ' . implode(', ', $this->allowedExtensions));
        }

        // Validar se é realmente uma imagem
        if (!$this->isValidImage($uploadedFile['tmp_name'])) {
            throw new Exception('Arquivo não é uma imagem válida');
        }

        // Criar diretório se não existir
        $typeDirectory = rtrim($this->basePath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . trim($type, DIRECTORY_SEPARATOR);
        if (!is_dir($typeDirectory)) {
            if (!mkdir($typeDirectory, 0755, true)) {
                throw new Exception('Não foi possível criar diretório para imagens');
            }
        }

        // Gerar nome único
        $filename = $prefix . uniqid(substr(md5(microtime()), 0, 8), true) . '.' . $extension;
        $fullPath = $typeDirectory . '/' . $filename;

        // Mover arquivo
        if (!move_uploaded_file($uploadedFile['tmp_name'], $fullPath)) {
            throw new Exception('Erro ao salvar arquivo');
        }

        // Otimizar imagem se necessário
        $this->optimizeImage($fullPath);

        return $filename;
    }

    /**
     * Otimiza uma imagem reduzindo qualidade se necessário
     */
    private function optimizeImage($fullPath)
    {
        $info = getimagesize($fullPath);
        if ($info === false) {
            return false;
        }

        $mime = $info['mime'];
        $maxWidth = 800;
        $maxHeight = 800;
        $quality = 85;

        // Carregar imagem
        $sourceImage = null;
        switch ($mime) {
            case 'image/jpeg':
                $sourceImage = imagecreatefromjpeg($fullPath);
                break;
            case 'image/png':
                $sourceImage = imagecreatefrompng($fullPath);
                break;
            case 'image/gif':
                $sourceImage = imagecreatefromgif($fullPath);
                break;
            default:
                return false;
        }

        if ($sourceImage === false) {
            return false;
        }

        $originalWidth = imagesx($sourceImage);
        $originalHeight = imagesy($sourceImage);

        // Verificar se precisa redimensionar
        if ($originalWidth <= $maxWidth && $originalHeight <= $maxHeight) {
            imagedestroy($sourceImage);
            return true;
        }

        // Calcular novas dimensões mantendo proporção
        $ratio = min($maxWidth / $originalWidth, $maxHeight / $originalHeight);
        $newWidth = (int)($originalWidth * $ratio);
        $newHeight = (int)($originalHeight * $ratio);

        // Criar nova imagem
        $newImage = imagecreatetruecolor($newWidth, $newHeight);

        // Preservar transparência para PNG e GIF
        if ($mime == 'image/png' || $mime == 'image/gif') {
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
            $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
            imagefilledrectangle($newImage, 0, 0, $newWidth, $newHeight, $transparent);
        }

        // Redimensionar
        imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $originalWidth, $originalHeight);

        // Salvar imagem otimizada
        $result = false;
        switch ($mime) {
            case 'image/jpeg':
                $result = imagejpeg($newImage, $fullPath, $quality);
                break;
            case 'image/png':
                $result = imagepng($newImage, $fullPath, 9);
                break;
            case 'image/gif':
                $result = imagegif($newImage, $fullPath);
                break;
        }

        imagedestroy($sourceImage);
        imagedestroy($newImage);

        return $result;
    }

    /**
     * Obtém URL da imagem padrão
     */
    public function getDefaultImageUrl($type)
    {
        // Use helper function for base URL detection
        if (function_exists('getBaseUrl')) {
            $baseUrl = getBaseUrl();
        } else {
            // Fallback for direct usage
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $baseUrl = $protocol . $host . '/DRM';
        }

        $defaults = [
            'users' => $baseUrl . '/assets/images/default-user.svg',
            'clients' => $baseUrl . '/assets/images/default-client.svg',
            'profile' => $baseUrl . '/assets/images/default-profile.svg',
            'evaluations' => $baseUrl . '/assets/images/default-evaluation.svg'
        ];

        return $defaults[$type] ?? $baseUrl . '/assets/images/default.svg';
    }

    /**
     * Sanitiza nome de arquivo
     */
    private function sanitizeFilename($filename)
    {
        // Remove caracteres perigosos
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);

        // Remove múltiplos pontos
        $filename = preg_replace('/\.+/', '.', $filename);

        return trim($filename);
    }

    /**
     * Valida se o arquivo é realmente uma imagem
     */
    private function isValidImage($filepath)
    {
        if (!file_exists($filepath)) {
            return false;
        }

        $info = getimagesize($filepath);
        if ($info === false) {
            return false;
        }

        $allowedMimes = [
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp'
        ];

        return in_array($info['mime'], $allowedMimes);
    }

    /**
     * Formata tamanho de arquivo
     */
    private function formatFileSize($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;

        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Limpa cache de imagens
     */
    public function clearCache()
    {
        $this->cache = [];
    }

    /**
     * Obtém estatísticas de imagens
     */
    public function getStats()
    {
        $stats = [
            'users' => 0,
            'clients' => 0,
            'profile' => 0,
            'evaluations' => 0,
            'total_size' => 0
        ];

        foreach (['users', 'clients', 'profile', 'evaluations'] as $type) {
            $images = $this->listImages($type);
            $stats[$type] = count($images);

            foreach ($images as $image) {
                if ($image['info']) {
                    $stats['total_size'] += $image['info']['size'];
                }
            }
        }

        return $stats;
    }
}
