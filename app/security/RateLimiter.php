<?php
namespace App\Security;

/**
 * Rate Limiter para prevenir ataques de fuerza bruta y abuso de API
 */
class RateLimiter
{
    
    const DEFAULT_LIMIT = 100;
    const DEFAULT_WINDOW = 3600;
    const LOGIN_LIMIT = 5;
    const LOGIN_WINDOW = 600;
    const API_LIMIT = 1000;
    const API_WINDOW = 3600;

    const KEY_PREFIX = 'ratelimit_';

    private static function getKey(string $identifier): string
    {
        return self::KEY_PREFIX . hash('sha256', $identifier);
    }

    public static function checkLimit($identifier, $limit = self::DEFAULT_LIMIT, $window = self::DEFAULT_WINDOW)
    {
        $key = self::getKey($identifier);
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [
                'count' => 0,
                'reset_at' => time() + $window
            ];
        }
        
        $bucket = $_SESSION[$key];
        
        if (time() > $bucket['reset_at']) {
            $_SESSION[$key] = [
                'count' => 0,
                'reset_at' => time() + $window
            ];
            $bucket = $_SESSION[$key];
        }
        
        if ($bucket['count'] >= $limit) {
            $remaining = $bucket['reset_at'] - time();
            throw RateLimitException::rateLimitExceeded($remaining);
        }
        
        return true;
    }

    public static function checkLoginAttempts($identifier, $limit = self::LOGIN_LIMIT, $window = self::LOGIN_WINDOW)
    {
        $key = self::getKey($identifier);
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [
                'count' => 0,
                'reset_at' => time() + $window
            ];
        }
        
        $bucket = $_SESSION[$key];
        
        if (time() > $bucket['reset_at']) {
            $_SESSION[$key] = [
                'count' => 0,
                'reset_at' => time() + $window
            ];
            $bucket = $_SESSION[$key];
        }
        
        $attemptsRemaining = $limit - $bucket['count'];
        
        if ($bucket['count'] >= $limit) {
            $remaining = $bucket['reset_at'] - time();
            $minutes = ceil($remaining / 60);
            $message = "Ha excedido el límite de {$limit} intentos. Su cuenta ha sido bloqueada. Intente de nuevo en {$minutes} minutos.";
            throw new RateLimitException($message, RateLimitException::EXCEPTION_ATTEMPTS_EXCEEDED, null, 0, $limit, true);
        }
        
        return [
            'attempts_remaining' => $attemptsRemaining,
            'attempts_used' => $bucket['count'],
            'attempts_total' => $limit,
            'reset_at' => $bucket['reset_at']
        ];
    }

    public static function recordFailedAttempt($identifier, $window = self::LOGIN_WINDOW, $limit = self::LOGIN_LIMIT)
    {
        $key = self::getKey($identifier);
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [
                'count' => 0,
                'reset_at' => time() + $window
            ];
        }
        
        if (time() > $_SESSION[$key]['reset_at']) {
            $_SESSION[$key] = [
                'count' => 0,
                'reset_at' => time() + $window
            ];
        }
        
        $_SESSION[$key]['count']++;
        
        $attemptsRemaining = $limit - $_SESSION[$key]['count'];
        $shouldLock = $_SESSION[$key]['count'] >= $limit;
        
        if ($shouldLock) {
            $_SESSION[$key]['account_locked'] = true;
            $_SESSION['account_locked_' . $identifier] = true;
        }
        
        return [
            'attempts_remaining' => max(0, $attemptsRemaining),
            'attempts_used' => $_SESSION[$key]['count'],
            'attempts_total' => $limit,
            'reset_at' => $_SESSION[$key]['reset_at'],
            'should_lock_account' => $shouldLock
        ];
    }

    public static function shouldLockAccount($identifier): bool
    {
        return isset($_SESSION['account_locked_' . $identifier]) && $_SESSION['account_locked_' . $identifier] === true;
    }

    public static function recordAttempt($identifier, $window = self::DEFAULT_WINDOW)
    {
        $key = self::getKey($identifier);
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [
                'count' => 0,
                'reset_at' => time() + $window
            ];
        }
        
        if (time() > $_SESSION[$key]['reset_at']) {
            $_SESSION[$key] = [
                'count' => 0,
                'reset_at' => time() + $window
            ];
        }
        
        $_SESSION[$key]['count']++;
    }

    public static function reset($identifier)
    {
        $key = self::getKey($identifier);
        unset($_SESSION[$key]);
    }

    public static function resetAll($identifier)
    {
        $key = self::getKey($identifier);
        unset($_SESSION[$key]);
        unset($_SESSION['account_locked_' . $identifier]);
    }

    public static function getInfo($identifier, $limit = self::DEFAULT_LIMIT, $window = self::DEFAULT_WINDOW)
    {
        $key = self::getKey($identifier);
        
        if (!isset($_SESSION[$key])) {
            return [
                'remaining' => $limit,
                'reset_at' => time() + $window,
                'exceeded' => false
            ];
        }
        
        $bucket = $_SESSION[$key];
        
        if (time() > $bucket['reset_at']) {
            return [
                'remaining' => $limit,
                'reset_at' => time() + $window,
                'exceeded' => false
            ];
        }
        
        return [
            'remaining' => max(0, $limit - $bucket['count']),
            'reset_at' => $bucket['reset_at'],
            'exceeded' => $bucket['count'] >= $limit
        ];
    }
}