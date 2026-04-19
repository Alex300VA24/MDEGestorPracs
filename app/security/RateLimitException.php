<?php
namespace App\Security;

/**
 * Excepción personalizada para Rate Limiter
 */
class RateLimitException extends \Exception
{
    const EXCEPTION_ATTEMPTS_EXCEEDED = 'ATTEMPTS_EXCEEDED';
    const EXCEPTION_RATE_LIMIT = 'RATE_LIMIT';

    private $attemptsRemaining;
    private $attemptsTotal;
    private $shouldLockAccount;

    public function __construct(
        string $message = "",
        int $code = 0,
        ?\Throwable $previous = null,
        int $attemptsRemaining = 0,
        int $attemptsTotal = 5,
        bool $shouldLockAccount = false
    ) {
        parent::__construct($message, $code, $previous);
        $this->attemptsRemaining = $attemptsRemaining;
        $this->attemptsTotal = $attemptsTotal;
        $this->shouldLockAccount = $shouldLockAccount;
    }

    public function getAttemptsRemaining(): int
    {
        return $this->attemptsRemaining;
    }

    public function getAttemptsTotal(): int
    {
        return $this->attemptsTotal;
    }

    public function shouldLockAccount(): bool
    {
        return $this->shouldLockAccount;
    }

    public static function attemptsExceeded(int $attemptsTotal = 5): self
    {
        $message = "Ha excedido el límite de {$attemptsTotal} intentos. Su cuenta ha sido bloqueada.";
        return new self($message, self::EXCEPTION_ATTEMPTS_EXCEEDED, null, 0, $attemptsTotal, true);
    }

    public static function attemptsRemaining(int $remaining, int $total): self
    {
        $message = "Credenciales incorrectas. Intentos restantes: {$remaining} de {$total}";
        return new self($message, self::EXCEPTION_ATTEMPTS_EXCEEDED, null, $remaining, $total, false);
    }

    public static function rateLimitExceeded(int $seconds): self
    {
        $message = "Rate limit excedido. Intente de nuevo en {$seconds} segundos";
        return new self($message, self::EXCEPTION_RATE_LIMIT);
    }
}