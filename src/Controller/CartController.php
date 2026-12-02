<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\Flash;
use App\Core\Money;
use App\Core\View;
use App\Service\CartService;
use InvalidArgumentException;

final class CartController
{
    public function __construct(
        private View $view,
        private CartService $cart,
        private Flash $flash
    ) {
    }

    public function show(): void
    {
        $lines = $this->cart->lines();

        if ($lines === []) {
            $this->view->render('cart/empty', ['title' => 'Корзина']);

            return;
        }

        $this->view->render('cart/index', [
            'title' => 'Корзина',
            'lines' => $lines,
            'count' => $this->cart->count(),
            'total' => Money::format($this->cart->total()),
            'maxQuantity' => CartService::MAX_QUANTITY,
        ]);
    }

    public function add(): void
    {
        $productId = $this->intFromPost('product_id');

        try {
            $product = $this->cart->add($productId);
            $this->flash->add('success', 'Товар «' . $product->name . '» добавлен в корзину');
        } catch (InvalidArgumentException $e) {
            $this->flash->add('error', $e->getMessage());
        }

        $this->redirect($this->returnTo('/cart'));
    }

    public function update(): void
    {
        try {
            $this->cart->set($this->intFromPost('product_id'), $this->intFromPost('quantity'));
            $this->flash->add('success', 'Количество обновлено');
        } catch (InvalidArgumentException $e) {
            $this->flash->add('error', $e->getMessage());
        }

        $this->redirect('/cart');
    }

    public function remove(): void
    {
        $this->cart->remove($this->intFromPost('product_id'));
        $this->flash->add('success', 'Товар удалён из корзины');

        $this->redirect('/cart');
    }

    public function clear(): void
    {
        $this->cart->clear();
        $this->flash->add('success', 'Корзина очищена');

        $this->redirect('/cart');
    }

    /**
     * Целое число из POST или 0, если поле пустое либо не число.
     * Допустимость значения решает CartService.
     */
    private function intFromPost(string $field): int
    {
        $value = filter_var($_POST[$field] ?? null, FILTER_VALIDATE_INT);

        return $value === false ? 0 : $value;
    }

    /**
     * Куда вернуть пользователя: только внутренний адрес сайта.
     */
    private function returnTo(string $default): string
    {
        $url = $_POST['return_to'] ?? '';

        if (
            is_string($url)
            && str_starts_with($url, '/')
            && !str_starts_with($url, '//')
            && !str_contains($url, '\\')
            && !preg_match('/[\r\n]/', $url)
        ) {
            return $url;
        }

        return $default;
    }

    private function redirect(string $url): never
    {
        header('Location: ' . $url, true, 303);
        exit;
    }
}
