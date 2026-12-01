<?php
declare(strict_types=1);

use App\Model\Category;
use App\Model\Product;

require_once __DIR__ . '/../src/autoload.php';

$product = new Product(10, 'Клавиатура', 3500, 4, 2);
echo $product->name . ' — ' . $product->formattedPrice() . "\n";
echo $product->isAvailable() ? "В наличии\n" : "Нет в наличии\n";

$category = new Category(4, 'Аксессуары');
echo $category->name . "\n";

try {
    new Product(0, 'Плохой товар', 100, 1, 1);
} catch (InvalidArgumentException $e) {
    echo 'Ошибка: ' . $e->getMessage() . "\n";
}
