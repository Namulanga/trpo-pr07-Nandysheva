<?php
declare(strict_types=1);

namespace App\Repository;

use App\Core\JsonFile;
use App\Model\Product;
use InvalidArgumentException;

final class ProductRepository
{
    /** @var array<int, Product>|null */
    private ?array $items = null;

    /** @var string[] */
    private array $skipped = [];

    public function __construct(private string $file)
    {
    }

    /**
     * @return Product[]
     */
    public function all(): array
    {
        return array_values($this->load());
    }
    /**
     * @return Product[]
     */
    public function search(?int $categoryId = null, string $sort = 'name'): array
    {
        $items = $this->all();

        if ($categoryId !== null) {
            $items = array_values(array_filter(
                $items,
                fn(Product $product): bool => $product->categoryId === $categoryId
            ));
        }

        usort($items, match ($sort) {
            'price' => fn(Product $a, Product $b): int => $a->price <=> $b->price,
            'price_desc' => fn(Product $a, Product $b): int => $b->price <=> $a->price,
            default => fn(Product $a, Product $b): int => strnatcasecmp($a->name, $b->name),
        });

        return $items;
    }


    public function find(int $id): ?Product
    {
        return $this->load()[$id] ?? null;
    }

    /**
     * Сообщения о строках, которые не удалось превратить в товар.
     *
     * @return string[]
     */
    public function skipped(): array
    {
        $this->load();

        return $this->skipped;
    }

    /**
     * @return array<int, Product>
     */
    private function load(): array
    {
        if ($this->items !== null) {
            return $this->items;
        }

        $this->items = [];

        foreach (JsonFile::read($this->file) as $index => $row) {
            $position = (int) $index + 1;

            if (!is_array($row)
                || !isset($row['id'], $row['name'], $row['price'], $row['category_id'])
                || !is_numeric($row['price'])
            ) {
                $this->skipped[] = 'Строка №' . $position . ' пропущена: не хватает обязательных полей';
                continue;
            }

            try {
                $product = new Product(
                    (int) $row['id'],
                    (string) $row['name'],
                    (float) $row['price'],
                    (int) $row['category_id'],
                    (int) ($row['stock'] ?? 0)
                );
            } catch (InvalidArgumentException $e) {
                $this->skipped[] = 'Строка №' . $position . ' пропущена: ' . $e->getMessage();
                continue;
            }

            $this->items[$product->id] = $product;
        }

        return $this->items;
    }
}
