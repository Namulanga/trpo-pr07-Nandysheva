<?php
/** @var \App\Model\Product $product */
/** @var string $categoryName */
?>
<nav class="breadcrumbs" aria-label="Навигация по каталогу">
    <a href="/catalog">Каталог</a> / <?= e($product->name) ?>
</nav>

<h1><?= e($product->name) ?></h1>

<dl class="details">
    <dt>Артикул</dt>
    <dd><?= $product->id ?></dd>

    <dt>Категория</dt>
    <dd><?= e($categoryName) ?></dd>

    <dt>Цена</dt>
    <dd><?= e($product->formattedPrice()) ?></dd>

    <dt>Наличие</dt>
    <dd>
        <?php if ($product->isAvailable()): ?>
            В наличии: <?= $product->stock ?> шт.
        <?php else: ?>
            Нет в наличии
        <?php endif; ?>
    </dd>
</dl>
<?php if ($product->isAvailable()): ?>
    <?php require __DIR__ . '/../cart/add-form.php'; ?>
<?php endif; ?>

<a class="button" href="/catalog">Назад в каталог</a>
