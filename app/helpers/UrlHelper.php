<?php

/**
 * URL Helper - Detecção automática de URL base
 */
class UrlHelper
{
    private static $baseUrl = null;
    
    /**
     * Detectar URL base automaticamente
     */
    public static function getBaseUrl($path = '')
    {
        if (self::$baseUrl === null) {
            self::detectBaseUrl();
        }
        
        return self::$baseUrl . ($path ? '/' . ltrim($path, '/') : '');
    }
    
    /**
     * Detectar URL base baseado na requisição atual
     */
    private static function detectBaseUrl()
    {
        // Determinar protocolo
        $protocol = self::getProtocol();
        
        // Determinar host com porta
        $host = self::getHostWithPort();
        
        // Determinar caminho base
        $basePath = self::getBasePath();
        
        self::$baseUrl = $protocol . '://' . $host . $basePath;
    }
    
    /**
     * Obter protocolo (http ou https)
     */
    private static function getProtocol()
    {
        if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
            return 'https';
        }
        
        if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
            return 'https';
        }
        
        if (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) {
            return 'https';
        }
        
        return 'http';
    }
    
    /**
     * Obter host com porta se necessário
     */
    private static function getHostWithPort()
    {
        // Verificar se HTTP_HOST já inclui a porta
        if (isset($_SERVER['HTTP_HOST'])) {
            return $_SERVER['HTTP_HOST'];
        }
        
        // Fallback: construir host + porta
        $host = $_SERVER['SERVER_NAME'] ?? 'localhost';
        $port = $_SERVER['SERVER_PORT'] ?? 80;
        
        // Não incluir porta padrão
        if (($port == 80 && self::getProtocol() === 'http') || 
            ($port == 443 && self::getProtocol() === 'https')) {
            return $host;
        }
        
        return $host . ':' . $port;
    }
    
    /**
     * Obter caminho base do projeto
     */
    private static function getBasePath()
    {
        // Se estivermos executando via CLI, usar configuração padrão
        if (!isset($_SERVER['REQUEST_URI'])) {
            return '/DRM';
        }
        
        // Detectar automaticamente baseado no script atual
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $requestUri = $_SERVER['REQUEST_URI'] ?? '';
        
        // Encontrar a parte comum entre script_name e request_uri
        $scriptDir = dirname($scriptName);
        
        // Se o diretório do script contém 'DRM', usar isso como base
        if (strpos($scriptDir, 'DRM') !== false) {
            $parts = explode('/', $scriptDir);
            foreach ($parts as $i => $part) {
                if ($part === 'DRM') {
                    return '/' . implode('/', array_slice($parts, 0, $i + 1));
                }
            }
        }
        
        // Fallback padrão
        return '/DRM';
    }
    
    /**
     * Obter URL completa atual
     */
    public static function getCurrentUrl()
    {
        $protocol = self::getProtocol();
        $host = self::getHostWithPort();
        $uri = $_SERVER['REQUEST_URI'] ?? '';
        
        return $protocol . '://' . $host . $uri;
    }
    
    /**
     * Verificar se estamos usando uma porta não padrão
     */
    public static function isNonStandardPort()
    {
        $port = $_SERVER['SERVER_PORT'] ?? 80;
        $protocol = self::getProtocol();
        
        return !(($port == 80 && $protocol === 'http') || 
                 ($port == 443 && $protocol === 'https'));
    }
    
    /**
     * Obter porta atual
     */
    public static function getCurrentPort()
    {
        return $_SERVER['SERVER_PORT'] ?? 80;
    }
    
    /**
     * Gerar URL para rota específica
     */
    public static function route($path = '')
    {
        return self::getBaseUrl($path);
    }
}