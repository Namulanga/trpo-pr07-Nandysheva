<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Model\Product;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;

final class CatalogController
{
    public function __construct(
        private View $view,
        private ProductRepository $products,
        private CategoryRepository $categories
    ) {
    }

    public function index(): void
    {
        $this->view->render('catalog/index', [
            'title' => 'Каталог',
            'rows' => $this->rows($this->products->all()),
            'warnings' => $this->products->skipped(),
        ]);
    }

    /**
     * @param Product[] $products
     * @return array<int, array{product: Product, categoryName: string}>
     */
    private function rows(array $products): array
    {
        $names = [];
        foreach ($this->categories->all() as $category) {
            $names[$category->id] = $category->name;
        }

        return array_map(
            fn(Product $product): array => [
                'product' => $product,
                'categoryName' => $names[$product->categoryId] ?? 'Без категории',
            ],
            $products
        );
    }
}
