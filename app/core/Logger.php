<?php

namespace App\Core;

/**
 * Logger simple con niveles PSR-3 básicos.
 * Escribe en el log de PHP (error_log) con formato estructurado.
 * En producción solo registra WARNING y superiores.
 * En desarrollo registra todo.
 */
class Logger
{
    const DEBUG   = 'DEBUG';
    const INFO    = 'INFO';
    const WARNING = 'WARNING';
    const ERROR   = 'ERROR';

    private static bool $debug = false;

    public static function configure(bool $debug): void
    {
        self::$debug = $debug;
    }

    public static function debug(string $message, array $context = []): void
    {
        if (self::$debug) {
            self::write(self::DEBUG, $message, $context);
        }
    }

    public static function info(string $message, array $context = []): void
    {
        if (self::$debug) {
            self::write(self::INFO, $message, $context);
        }
    }

    public static function warning(string $message, array $context = []): void
    {
        self::write(self::WARNING, $message, $context);
    }

    public static function error(string $message, array $context = []): void
    {
        self::write(self::ERROR, $message, $context);
    }

    private static function write(string $level, string $message, array $context): void
    {
        $contextStr = empty($context) ? '' : ' ' . json_encode($context, JSON_UNESCAPED_UNICODE);
        error_log(sprintf('[%s] %s%s', $level, $message, $contextStr));
    }
}
