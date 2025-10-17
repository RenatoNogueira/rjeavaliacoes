<?php

// Incluir ImageManager se não foi carregado
if (!class_exists('ImageManager')) {
    require_once __DIR__ . '/../Services/ImageManager.php';
}

// Instância global do ImageManager
$_imageManagerInstance = null;

/**
 * Obtém instância do ImageManager
 */
function getImageManager() {
    global $_imageManagerInstance;
    if ($_imageManagerInstance === null) {
        $_imageManagerInstance = new ImageManager();
    }
    return $_imageManagerInstance;
}

/**
 * Gera URL robusta para imagens de upload
 */
function imageUrl($filename, $type = null) {
    if (empty($filename)) {
        return getImageManager()->getDefaultImageUrl($type ?? 'users');
    }
    
    // Detectar tipo baseado no caminho se não fornecido
    if ($type === null) {
        $type = detectImageType($filename);
    }
    
    return getImageManager()->getImageUrl($filename, $type);
}

/**
 * Verifica se uma imagem existe
 */
function imageExists($filename, $type = null) {
    if (empty($filename)) {
        return false;
    }
    
    // Detectar tipo baseado no caminho se não fornecido
    if ($type === null) {
        $type = detectImageType($filename);
    }
    
    return getImageManager()->imageExists($filename, $type);
}

/**
 * Detecta o tipo de imagem baseado no caminho
 */
function detectImageType($filename) {
    $filename = trim($filename);
    
    // Remover prefixo de uploads se existir
    if (strpos($filename, 'uploads/') === 0) {
        $filename = substr($filename, 8);
    }
    
    // Detectar baseado no prefixo do diretório
    if (strpos($filename, 'users/') === 0) {
        return 'users';
    } elseif (strpos($filename, 'clients/') === 0) {
        return 'clients';
    } elseif (strpos($filename, 'profile/') === 0) {
        return 'profile';
    } elseif (strpos($filename, 'evaluations/') === 0) {
        return 'evaluations';
    }
    
    // Padrão
    return 'users';
}

/**
 * Gera URL para foto de usuário
 */
function userPhotoUrl($filename) {
    return imageUrl($filename, 'users');
}

/**
 * Gera URL para foto de cliente
 */
function clientPhotoUrl($filename) {
    return imageUrl($filename, 'clients');
}

/**
 * Gera URL para foto de perfil
 */
function profilePhotoUrl($filename) {
    return imageUrl($filename, 'profile');
}

/**
 * Gera tag img completa com fallback
 */
function imageTag($filename, $type = 'users', $alt = '', $class = '', $attributes = []) {
    $url = imageUrl($filename, $type);
    $defaultUrl = getImageManager()->getDefaultImageUrl($type);
    
    $attrs = [];
    $attrs[] = 'src="' . htmlspecialchars($url) . '"';
    $attrs[] = 'alt="' . htmlspecialchars($alt) . '"';
    
    if (!empty($class)) {
        $attrs[] = 'class="' . htmlspecialchars($class) . '"';
    }
    
    // Adicionar fallback automático
    $attrs[] = 'onerror="this.onerror=null; this.src=\'' . htmlspecialchars($defaultUrl) . '\'"';
    
    // Adicionar atributos customizados
    foreach ($attributes as $key => $value) {
        $attrs[] = htmlspecialchars($key) . '="' . htmlspecialchars($value) . '"';
    }
    
    return '<img ' . implode(' ', $attrs) . '>';
}

/**
 * Gera avatar com fallback para ícone
 */
function avatarTag($filename, $type = 'users', $alt = 'Avatar', $size = '8') {
    $class = "h-{$size} w-{$size} rounded-full object-cover border-2 border-gray-200 dark:border-dark-600";
    $fallbackClass = "h-{$size} w-{$size} bg-gray-100 dark:bg-dark-700 rounded-full flex items-center justify-center border-2 border-gray-200 dark:border-dark-600";
    
    if (empty($filename) || !imageExists($filename, $type)) {
        return '<div class="' . $fallbackClass . '"><i class="fas fa-user text-gray-400 dark:text-gray-500"></i></div>';
    }
    
    $url = imageUrl($filename, $type);
    
    return '<img src="' . htmlspecialchars($url) . '" alt="' . htmlspecialchars($alt) . '" class="' . $class . '" onerror="this.style.display=\'none\'; this.nextElementSibling.style.display=\'flex\'"><div class="' . $fallbackClass . '" style="display: none;"><i class="fas fa-user text-gray-400 dark:text-gray-500"></i></div>';
}

/**
 * Obtém informações de uma imagem
 */
function getImageInfo($filename, $type = 'users') {
    return getImageManager()->getImageInfo($filename, $type);
}

/**
 * Salva uma imagem enviada
 */
function saveUploadedImage($uploadedFile, $type = 'users', $prefix = '') {
    return getImageManager()->saveUploadedImage($uploadedFile, $type, $prefix);
}

// Incluir UrlHelper se não foi carregado
if (!class_exists('UrlHelper')) {
    require_once __DIR__ . '/UrlHelper.php';
}

/**
 * Obtém a URL base com detecção automática de porta
 */
function getBaseUrl($path = '') {
    return UrlHelper::getBaseUrl($path);
}
