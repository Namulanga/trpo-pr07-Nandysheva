<?php
declare(strict_types=1);

namespace App\Model;
use App\Core\Money; 

use InvalidArgumentException;

final class Product
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly float $price,
        public readonly int $categoryId,
        public readonly int $stock
    ) {
        if ($id <= 0) {
            throw new InvalidArgumentException('Идентификатор товара должен быть положительным числом');
        }

        if (trim($name) === '') {
            throw new InvalidArgumentException('Название товара не может быть пустым');
        }

        if ($price < 0) {
            throw new InvalidArgumentException('Цена товара не может быть отрицательной');
        }

        if ($categoryId <= 0) {
            throw new InvalidArgumentException('Идентификатор категории должен быть положительным числом');
        }

        if ($stock < 0) {
            throw new InvalidArgumentException('Остаток на складе не может быть отрицательным');
        }
    }

    public function isAvailable(): bool
    {
        return $this->stock > 0;
    }

    public function formattedPrice(): string
    {
        return Money::format($this->price);
    }

}
