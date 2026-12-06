<?php

namespace App\Core;

use ErrorException;
use Throwable;

class ErrorHandler
{

    public static function register(): void
    {
        set_error_handler([self::class, 'handleError']);
        set_exception_handler([self::class, 'handleException']);
        register_shutdown_function([self::class, 'handleShutdown']);
    }

    public static function handleError(int $errno, string $errstr, string $errfile, int $errline): bool
    {
        if (!(error_reporting() & $errno)) {
            return false;
        }

        throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
    }

    public static function handleException(Throwable $exception): void
    {
        self::logError($exception);

        if ($_ENV['DEVMODE'] == 'dev') {
            self::showError($exception);
        } else {
            self::redirectToErrorPage();
        }
    }

    public static function handleShutdown(): void
    {
        $error = error_get_last();

        if ($error === null) {
            return;
        }

        $fatalErrors = [
            E_ERROR,
            E_PARSE,
            E_CORE_ERROR,
            E_COMPILE_ERROR,
            E_USER_ERROR,
        ];

        if (!\in_array($error['type'], $fatalErrors)) {
            return;
        }

        $exception = new ErrorException(
            $error['message'],
            0,
            $error['type'],
            $error['file'],
            $error['line'],
        );

        self::logError($exception);

        if ($_ENV['DEVMODE'] === 'dev') {
            self::showError($exception);
        } else {
            self::redirectToErrorPage();
        }
    }

    private static function redirectToErrorPage(): void
    {
        if (headers_sent($file, $line)) {
            error_log("Переадресация на страницу ошибки невозможна, заголовки уже отправлены в файле $file на строке $line.");
            return;
        }

        App::$app->response->redirect('/error/general');
        // header('Location: /error/general', true, 303);
        exit;
    }

    private static function logError(Throwable $exception): void
    {
        http_response_code(500);

        $folder = App::$app::$ROOTPATH . DIRECTORY_SEPARATOR . $_ENV['LOG_FOLDER'];
        try {
            if (!is_dir($folder)) {
                mkdir($folder, 0770, true);
            }

            $file = $folder . DIRECTORY_SEPARATOR . $_ENV['ERROR_LOG_FILE'];

            $message = sprintf(
                "[%s] Ошибка: %s в файле %s на строке %d\nStack trace:\n%s\n\n",
                date('d.m.Y H:i:s'),
                $exception->getMessage(),
                $exception->getFile(),
                $exception->getLine(),
                $exception->getTraceAsString()
            );

            file_put_contents($file, $message, FILE_APPEND | LOCK_EX);
        } catch (Throwable $e) {
            error_log("Не удалось создать папку для логов: " . $e->getMessage());
        }
    }

    private static function showError(Throwable $exception): void
    {
        echo "<h1>Ошибка</h1>";
        echo "<p>" . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>Файл: " . htmlspecialchars($exception->getFile(), ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>Строка: " . $exception->getLine() . "</p>";
        echo '<pre>' . htmlspecialchars($exception->getTraceAsString(), ENT_QUOTES, 'UTF-8') . '</pre>';
        echo '<p><a href="/">Вернуться на главную</a></p>';
    }
}
