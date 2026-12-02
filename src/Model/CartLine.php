<?php
declare(strict_types=1);

namespace App\Model;

use App\Core\Money;
use InvalidArgumentException;

final class CartLine
{
    public function __construct(
        public readonly Product $product,
        public readonly int $quantity
    ) {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Количество в строке корзины должно быть не меньше 1');
        }
    }

    public function total(): float
    {
        return $this->product->price * $this->quantity;
    }

    public function formattedTotal(): string
    {
        return Money::format($this->total());
    }
}
