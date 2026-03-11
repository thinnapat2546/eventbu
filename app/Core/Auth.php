<?php
namespace App\Core;

class Auth {
    public static function boot(): void {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public static function user(): ?array {
        self::boot();
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool {
        return self::user() !== null;
    }

    public static function login(array $user): void {
        self::boot();
        $_SESSION['user'] = $user;
    }

    public static function logout(): void {
        self::boot();
        unset($_SESSION['user']);
        session_destroy();
    }

    public static function id(): ?int {
        return self::user()['id'] ?? null;
    }

    public static function role(): ?string {
        return self::user()['role'] ?? null;
    }
}
