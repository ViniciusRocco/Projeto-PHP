<?php

declare(strict_types=1);

namespace App\Core;

class Auth
{
    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['auth_user'] = [
            'id' => (int) $user['id_user'],
            'name' => (string) $user['name'],
            'email' => (string) $user['email'],
        ];
    }

    public static function logout(): void
    {
        unset($_SESSION['auth_user']);
        session_regenerate_id(true);
    }

    public static function check(): bool
    {
        return isset($_SESSION['auth_user']['id']);
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        return $_SESSION['auth_user'];
    }

    public static function id(): ?int
    {
        $user = self::user();

        if ($user === null) {
            return null;
        }

        return (int) $user['id'];
    }
}
