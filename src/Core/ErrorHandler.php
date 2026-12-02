<?php

namespace App\Core;

use Throwable;

class ErrorHandler
{

    public static function register(): void
    {
        set_exception_handler([self::class, 'handleException']);
    }

    public static function handleException(Throwable $exception): void
    {
        // Логировать ошибку
        if ($_ENV['DEVMODE'] == 'dev') {
            // Отобразить ошибку
        } else {
            self::redirectToErrorPage();
        }
    }

    private static function redirectToErrorPage(): void
    {
        if (headers_sent()) {
            return;
        }

        header('location: /error/general', true, 303);
        exit;
    }
}
