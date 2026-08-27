<?php

declare(strict_types=1);

namespace App\Core;

class Flash
{
    public static function add(string $type, string $message): void
    {
        $_SESSION['flash_messages'][] = compact('type', 'message');
    }

    public static function pull(): array
    {
        $messages = $_SESSION['flash_messages'] ?? [];
        unset($_SESSION['flash_messages']);
        return $messages;
    }
}
