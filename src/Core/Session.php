<?php

namespace App\Core;

class Session {

    protected const FLASH_KEY = 'flash_messages';
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $flashMessages = $_SESSION[self::FLASH_KEY] ?? [];

        foreach ($flashMessages as $key => &$flashMessage) {
            $flashMessage['remove'] = true;
        }

        $_SESSION[self::FLASH_KEY] = $flashMessages;
    }

    public function __destruct()
    {
        $this->removeFlashMessages();
    }

    public function set(string $key, string $value): void {
        $_SESSION[$key] = $value;
    }

    public function get(string $key) {
        return $_SESSION[$key] ?? null;
    }

    public function remove(string $key): void {
        unset($_SESSION[$key]);
    }

    public function setFlash(string $key, string $message): void {
        $_SESSION[self::FLASH_KEY][$key] = ['remove' => false, 'value' => $message];
    }

    public function getFlash(string $key): ?string {
        return $_SESSION[self::FLASH_KEY][$key]['value'] ?? false;
        
    }

    public function removeFlashMessages(): void {
        $flashMessages = $_SESSION[self::FLASH_KEY] ?? [];
        foreach ($flashMessages as $flashKey => &$flashMessage) {
            if ($flashMessage['remove']) {
                unset($flashMessages[$flashKey]);
            }
        }

        $_SESSION[self::FLASH_KEY] = $flashMessages;
    }
    public function hasFlash(string $value): bool {
        return isset($_SESSION[self::FLASH_KEY][$value]);
    }
    
}