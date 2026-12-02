<?php
declare(strict_types=1);

namespace App\Core;

final class Flash
{
    public function add(string $type, string $message): void
    {
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }

    /**
     * Отдаёт сообщения и сразу удаляет их из session.
     *
     * @return array<int, array{type: string, message: string}>
     */
    public function pull(): array
    {
        $messages = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);

        return is_array($messages) ? $messages : [];
    }
}
