<?php
declare(strict_types=1);

use App\Repository\ProductRepository;
use App\Service\CartService;

require_once __DIR__ . '/../src/autoload.php';
require_once __DIR__ . '/../src/Core/helpers.php';

$root = dirname(__DIR__);

$scenarios = json_decode(
    (string) file_get_contents($root . '/data/cart_scenarios.json'),
    true,
    512,
    JSON_THROW_ON_ERROR
);

$datasetPrices = [];
foreach (
    json_decode(
        (string) file_get_contents($root . '/data/products.json'),
        true,
        512,
        JSON_THROW_ON_ERROR
    ) as $row
) {
    $datasetPrices[(int) $row['id']] = (float) $row['price'];
}

$cart = new CartService(new ProductRepository($root . '/data/products.json'));
$failed = 0;

foreach ($scenarios as $index => $scenario) {
    $_SESSION = [];
    $problems = [];

    foreach ($scenario['steps'] as $step) {
        $parts = explode(':', $step);
        $action = array_shift($parts);

        try {
            match ($action) {
                'add' => $cart->add((int) $parts[0]),
                'remove' => $cart->remove((int) $parts[0]),
                'set' => $cart->set((int) $parts[0], (int) $parts[1]),
                default => throw new RuntimeException('Неизвестное действие: ' . $action),
            };
        } catch (InvalidArgumentException $e) {
            $problems[] = "шаг $step отклонён: " . $e->getMessage();
        }
    }

    $expected = [];
    foreach ($scenario['expected'] as $id => $quantity) {
        $expected[(int) $id] = (int) $quantity;
    }
    $actual = $cart->quantities();
    ksort($expected);
    ksort($actual);

    if ($actual !== $expected) {
        $problems[] = 'ожидали ' . json_encode($expected) . ', получили ' . json_encode($actual);
    }

    $expectedTotal = 0.0;
    foreach ($expected as $id => $quantity) {
        $expectedTotal += $datasetPrices[$id] * $quantity;
    }

    if (abs($cart->total() - $expectedTotal) > 0.001) {
        $problems[] = "сумма {$cart->total()}, ожидали $expectedTotal";
    }

    $failed += $problems === [] ? 0 : 1;
    echo ($problems === [] ? 'OK      ' : 'ОШИБКА  ') . 'сценарий ' . ($index + 1)
        . ': товаров ' . $cart->count() . ', сумма ' . $cart->total()
        . ($problems === [] ? '' : ' (' . implode('; ', $problems) . ')') . "\n";
}

$negative = [
    'количество 0' => function () use ($cart): void {
        $_SESSION = [];
        $cart->add(1);
        $cart->set(1, 0);
    },
    'количество -5' => function () use ($cart): void {
        $_SESSION = [];
        $cart->add(1);
        $cart->set(1, -5);
    },
    'количество 100' => function () use ($cart): void {
        $_SESSION = [];
        $cart->add(1);
        $cart->set(1, 100);
    },
    'неизвестный товар' => function () use ($cart): void {
        $_SESSION = [];
        $cart->add(999);
    },
    'изменение товара вне корзины' => function () use ($cart): void {
        $_SESSION = [];
        $cart->set(2, 3);
    },
];

foreach ($negative as $title => $action) {
    try {
        $action();
        $failed++;
        echo "ОШИБКА  $title: исключения нет\n";
    } catch (InvalidArgumentException $e) {
        $kept = $cart->quantities();
        $ok = array_sum($kept) <= 1;
        $failed += $ok ? 0 : 1;
        echo ($ok ? 'OK      ' : 'ОШИБКА  ') . "$title: отклонено — {$e->getMessage()}\n";
    }
}

exit($failed === 0 ? 0 : 1);
