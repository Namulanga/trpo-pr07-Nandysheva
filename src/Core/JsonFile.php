<?php
declare(strict_types=1);

namespace App\Core;

use JsonException;
use RuntimeException;

final class JsonFile
{
    /**
     * @return array<int|string, mixed>
     */
    public static function read(string $path): array
    {
        $name = basename($path);

        if (!is_file($path)) {
            throw new RuntimeException('Файл не найден: ' . $name);
        }

        try {
            $data = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new RuntimeException('Файл ' . $name . ' содержит неверный JSON: ' . $e->getMessage());
        }

        if (!is_array($data)) {
            throw new RuntimeException('Файл ' . $name . ' должен содержать список или объект');
        }

        return $data;
    }
}
