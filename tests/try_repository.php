<?php
declare(strict_types=1);

use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;

require_once __DIR__ . '/../src/autoload.php';

$products = new ProductRepository(__DIR__ . '/../data/products.json');
$categories = new CategoryRepository(__DIR__ . '/../data/categories.json');

echo 'Товаров: ' . count($products->all()) . "\n";
echo 'Категорий: ' . count($categories->all()) . "\n";

$first = $products->find(1);
echo $first->name . ', ' . $first->formattedPrice() . ', категория ' . $categories->find($first->categoryId)->name . "\n";

var_dump($products->find(999));
echo 'Пропущено строк: ' . count($products->skipped()) . "\n";
