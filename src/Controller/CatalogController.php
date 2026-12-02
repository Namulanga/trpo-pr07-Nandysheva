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
        $categoryId = $this->categoryFromQuery();
        $categoryExists = $categoryId === null || $this->categories->find($categoryId) !== null;
        $products = $categoryExists ? $this->products->search($categoryId) : [];

        $this->view->render('catalog/index', [
            'title' => 'Каталог',
            'rows' => $this->rows($products),
            'warnings' => $this->products->skipped(),
            'categories' => $this->categories->all(),
            'selectedCategory' => $categoryId,
            'notice' => $categoryExists ? null : 'Такой категории нет, поэтому список пуст.',
        ]);
    }
    private function categoryFromQuery(): ?int
    {
        $raw = $_GET['category'] ?? '';

        if ($raw === '') {
            return null;
        }

        $id = filter_var($raw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        return $id === false ? 0 : $id;
    }

    public function show(): void
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $product = $id === false ? null : $this->products->find($id);

        if ($product === null) {
            http_response_code(404);
            $this->view->render('catalog/not-found', ['title' => 'Товар не найден']);

            return;
        }

        $category = $this->categories->find($product->categoryId);

        $this->view->render('catalog/show', [
            'title' => $product->name,
            'product' => $product,
            'categoryName' => $category?->name ?? 'Без категории',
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
