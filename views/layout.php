<?php
$storeName = $storeName ?? 'Мой магазин';
$title = $title ?? '';
$content = $content ?? '';
/** @var int $cartCount */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? e($title) . ' — ' : '' ?><?= e($storeName) ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="/"><?= e($storeName) ?></a>
        <nav class="nav" aria-label="Основная навигация">
            <a href="/">Главная</a>
            <a href="/catalog">Каталог</a>
            <a href="/about">О магазине</a>
            <a href="/cart">Корзина<?php if (($cartCount ?? 0) > 0): ?> <span class="cart-count"><?= (int) $cartCount ?></span><?php endif; ?></a>
        </nav>
    </div>
</header>

<main class="container">
    <?php foreach ($flash ?? [] as $message): ?>
    <p class="notice notice-<?= e($message['type']) ?>"><?= e($message['message']) ?></p>
    <?php endforeach; ?>
    <?= $content ?>
</main>

<footer class="site-footer">
    <div class="container">© <?= date('Y') ?> <?= e($storeName) ?>. Учебный проект ТРПО.</div>
</footer>
</body>
</html>
