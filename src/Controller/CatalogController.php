<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Model\Product;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;

final class CatalogController
{
    private const SORTS = [
        'name' => 'По названию',
        'price' => 'Сначала дешёвые',
        'price_desc' => 'Сначала дорогие',
    ];

    public function __construct(
        private View $view,
        private ProductRepository $products,
        private CategoryRepository $categories
    ) {
    }

    public function index(): void
    {
        $categoryId = $this->categoryFromQuery();
        $sort = $this->sortFromQuery();
        $categoryExists = $categoryId === null || $this->categories->find($categoryId) !== null;
        $products = $categoryExists ? $this->products->search($categoryId, $sort) : [];

        $this->view->render('catalog/index', [
            'title' => 'Каталог',
            'rows' => $this->rows($products),
            'warnings' => $this->products->skipped(),
            'categories' => $this->categories->all(),
            'selectedCategory' => $categoryId,
            'sort' => $sort,
            'sorts' => self::SORTS,
            'notice' => $categoryExists ? null : 'Такой категории нет, поэтому список пуст.',
            'returnTo' => $_SERVER['REQUEST_URI'] ?? '/catalog',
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
            'returnTo' => $_SERVER['REQUEST_URI'] ?? '/catalog',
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
    private function sortFromQuery(): string
    {
        $sort = $_GET['sort'] ?? 'name';

        return is_string($sort) && isset(self::SORTS[$sort]) ? $sort : 'name';
    }

}
