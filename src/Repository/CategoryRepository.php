<?php
declare(strict_types=1);

namespace App\Repository;

use App\Core\JsonFile;
use App\Model\Category;
use App\Model\Product;
use InvalidArgumentException;

final class CategoryRepository
{
    /** @var array<int, Category>|null */
    private ?array $items = null;

    public function __construct(private string $file)
    {
    }

    /**
     * @return Category[]
     */
    public function all(): array
    {
        return array_values($this->load());
    }

    public function find(int $id): ?Category
    {
        return $this->load()[$id] ?? null;
    }

    /**
     * @return array<int, Category>
     */
    private function load(): array
    {
        if ($this->items !== null) {
            return $this->items;
        }

        $this->items = [];

        foreach (JsonFile::read($this->file) as $row) {
            if (!is_array($row) || !isset($row['id'], $row['name'])) {
                continue;
            }

            try {
                $category = new Category((int) $row['id'], (string) $row['name']);
            } catch (InvalidArgumentException) {
                continue;
            }

            $this->items[$category->id] = $category;
        }

        return $this->items;
    }
}
