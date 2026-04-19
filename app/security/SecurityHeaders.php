<?php
namespace App\Security;

/**
 * Gestor de headers de seguridad HTTP
 */
class SecurityHeaders {
    
    /**
     * Aplicar todos los headers de seguridad recomendados
     */
    public static function applyAllHeaders(bool $isHttps = true, string $nonce = ''): void
    {
        // Prevenir MIME sniffing
        header('X-Content-Type-Options: nosniff');
        
        // Protección contra clickjacking
        header('X-Frame-Options: DENY');
        
        // Política de referrer
        header('Referrer-Policy: strict-origin-when-cross-origin');
        
        // Content Security Policy
        header("Content-Security-Policy: " . self::getCSPHeader($isHttps, $nonce));
        
        // HSTS solo en HTTPS real
        if ($isHttps) {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
        }
        
        // Permisos de características
        header('Permissions-Policy: geolocation=(), microphone=(), camera=(), payment=()');
        
        // Información de servidor
        header_remove('Server');
        header_remove('X-Powered-By');
        
        // Cache control para recursos sensibles
        header('Cache-Control: no-cache, no-store, must-revalidate, private');
        header('Pragma: no-cache');
        header('Expires: 0');
    }
    
    /**
     * Obtener CSP header completo con nonce para scripts inline.
     * En HTTP (desarrollo) se permiten recursos http: para no bloquear assets locales.
     * En HTTPS (producción) solo se permiten recursos https:.
     */
    public static function generateNonce(): string
    {
        return base64_encode(random_bytes(16));
    }

    private static function getCSPHeader(bool $isHttps = true, string $nonce = ''): string
    {
        // En producción (HTTPS) solo https:, en desarrollo también http:
        $externalScheme = $isHttps ? 'https:' : 'http: https:';

        // script-src: con nonce permite inline; sin nonce solo 'self' + esquema del entorno
        if ($nonce) {
            $scriptSrc = "script-src 'self' 'nonce-{$nonce}'";
        } else {
            $scriptSrc = $isHttps
                ? "script-src 'self'"
                : "script-src 'self' http:";
        }

        // style-src: permite inline (necesario para Tailwind/estilos en <style>) + esquema
        $styleSrc = $isHttps
            ? "style-src 'self' 'unsafe-inline'"
            : "style-src 'self' 'unsafe-inline' http:";

        $directives = [
            "default-src 'self'",
            $scriptSrc,
            $styleSrc,
            "img-src 'self' data: {$externalScheme}",
            "font-src 'self' data: {$externalScheme}",
            "connect-src 'self'",
            "frame-ancestors 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "object-src 'none'",
        ];

        return implode('; ', $directives);
    }
    
    /**
     * Header para evitar MIME sniffing
     */
    public static function preventMimeSniffer() {
        header('X-Content-Type-Options: nosniff');
    }
    
    /**
     * Header para prevenir clickjacking
     */
    public static function preventClickjacking() {
        header('X-Frame-Options: SAMEORIGIN');
    }
    
    /**
     * Header para XSS protection
     */
    public static function xssProtection() {
        header('X-XSS-Protection: 1; mode=block');
    }
    
    /**
     * Header para HTTPS
     */
    public static function enforceHTTPS() {
        if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off') {
            header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
            exit;
        }
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
    }
    
    /**
     * Eliminar headers que expongan información del servidor
     */
    public static function hideSensitiveHeaders() {
        header_remove('Server');
        header_remove('X-Powered-By');
        header_remove('X-AspNet-Version');
        header_remove('X-Runtime');
    }
}
