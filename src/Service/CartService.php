<?php
declare(strict_types=1);

namespace App\Service;

use App\Model\CartLine;
use App\Model\Product;
use App\Repository\ProductRepository;
use InvalidArgumentException;

final class CartService
{
    public const MAX_QUANTITY = 99;

    public function __construct(private ProductRepository $products)
    {
    }

    public function add(int $productId): Product
    {
        $product = $this->products->find($productId);

        if ($product === null) {
            throw new InvalidArgumentException('Такого товара нет в каталоге');
        }

        if (!$product->isAvailable()) {
            throw new InvalidArgumentException('Товара «' . $product->name . '» нет в наличии');
        }

        $quantity = $this->quantities()[$productId] ?? 0;

        if ($quantity >= self::MAX_QUANTITY) {
            throw new InvalidArgumentException('В корзине уже максимум: ' . self::MAX_QUANTITY . ' шт.');
        }

        $_SESSION['cart'][$productId] = $quantity + 1;

        return $product;
    }

    public function set(int $productId, int $quantity): void
    {
        if ($quantity < 1 || $quantity > self::MAX_QUANTITY) {
            throw new InvalidArgumentException('Количество должно быть целым числом от 1 до ' . self::MAX_QUANTITY);
        }

        if (!isset($this->quantities()[$productId])) {
            throw new InvalidArgumentException('Этого товара нет в корзине');
        }

        $_SESSION['cart'][$productId] = $quantity;
    }

    public function remove(int $productId): void
    {
        unset($_SESSION['cart'][$productId]);
    }

    public function clear(): void
    {
        unset($_SESSION['cart']);
    }

    /**
     * Сырое состояние корзины: id товара => количество.
     *
     * @return array<int, int>
     */
    public function quantities(): array
    {
        $stored = $_SESSION['cart'] ?? [];
        $result = [];

        if (!is_array($stored)) {
            return $result;
        }

        foreach ($stored as $productId => $quantity) {
            if (is_int($productId) && is_int($quantity) && $quantity > 0) {
                $result[$productId] = $quantity;
            }
        }

        return $result;
    }

    public function count(): int
    {
        return array_sum($this->quantities());
    }

    /**
     * @return CartLine[]
     */
    public function lines(): array
    {
        $lines = [];

        foreach ($this->quantities() as $productId => $quantity) {
            $product = $this->products->find($productId);

            if ($product !== null) {
                $lines[] = new CartLine($product, $quantity);
            }
        }

        return $lines;
    }

    public function total(): float
    {
        $total = 0.0;

        foreach ($this->lines() as $line) {
            $total += $line->total();
        }

        return $total;
    }
}
