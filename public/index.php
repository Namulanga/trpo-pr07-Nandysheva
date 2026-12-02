<?php
declare(strict_types=1);

use App\Controller\CartController;
use App\Controller\CatalogController;
use App\Controller\ErrorController;
use App\Controller\HomeController;
use App\Core\Flash;
use App\Core\RouteLoader;
use App\Core\Router;
use App\Core\View;
use App\Model\PageContent;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use App\Service\CartService;

require_once __DIR__ . '/../src/bootstrap.php';

$rootDir = dirname(__DIR__);

try {
    $pages = new PageContent($rootDir . '/data/pages.json');
    $products = new ProductRepository($rootDir . '/data/products.json');
    $categories = new CategoryRepository($rootDir . '/data/categories.json');
    $cart = new CartService($products);
    $flash = new Flash();

    $view = new View($rootDir . '/views', [
        'storeName' => $pages->storeName(),
        'cartCount' => $cart->count(),
        'flash' => $flash->pull(),
    ]);

    $home = new HomeController($view, $pages);
    $catalog = new CatalogController($view, $products, $categories);
    $cartController = new CartController($view, $cart, $flash);
    $errors = new ErrorController($view);

    $routes = (new RouteLoader($rootDir . '/data/routes.csv'))->load([
        'HomeController' => $home,
        'CatalogController' => $catalog,
        'CartController' => $cartController,
        'ErrorController' => $errors,
    ]);

    $router = new Router($routes, [$errors, 'notFound']);
    $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (RuntimeException $e) {
    http_response_code(500);

    $errorView = new View($rootDir . '/views', ['storeName' => 'Учебный магазин']);
    $errorView->render('error', [
        'title' => 'Ошибка',
        'message' => $e->getMessage(),
    ]);
}
