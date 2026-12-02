<?php
$warnings = $warnings ?? [];
$rows = $rows ?? [];
$categories = $categories ?? [];
$selectedCategory = $selectedCategory ?? null;
$notice = $notice ?? null;

$sorts = $sorts ?? [
    'name' => 'По названию',
    'price' => 'По цене',
];

$sort = $sort ?? 'name';
?>
<h1>Каталог</h1>

<?php foreach ($warnings as $warning): ?>
    <p class="notice notice-warning"><?= e($warning) ?></p>
<?php endforeach; ?>
<form class="filter" method="get" action="/catalog">
    <label>
        Категория
        <select name="category">
            <option value="">Все категории</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category->id ?>"<?= $selectedCategory === $category->id ? ' selected' : '' ?>>
                    <?= e($category->name) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        Сортировка
        <select name="sort">
            <?php foreach ($sorts as $value => $label): ?>
                <option value="<?= e($value) ?>"<?= $sort === $value ? ' selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </label>

    <button class="button" type="submit">Применить</button>
    <a href="/catalog">Сбросить</a>
</form>

<?php if ($notice !== null): ?>
    <p class="notice"><?= e($notice) ?></p>
<?php endif; ?>

<p class="muted">Найдено товаров: <?= count($rows) ?></p>

<?php if ($rows === []): ?>
    <p class="empty">По выбранным условиям товаров нет.</p>
<?php else: ?>
    <div class="product-grid">
        <?php foreach ($rows as $row): ?>
            <?php $product = $row['product']; ?>
            <article class="product-card">
                <h2 class="product-title">
                    <a href="/product?id=<?= $product->id ?>"><?= e($product->name) ?></a>
                </h2>
                <p class="muted"><?= e($row['categoryName']) ?></p>
                <p class="product-price"><?= e($product->formattedPrice()) ?></p>
                <?php if ($product->isAvailable()): ?>
                    <span class="badge badge-ok">В наличии: <?= $product->stock ?></span>
                    <?php require __DIR__ . '/../cart/add-form.php'; ?>
                <?php else: ?>
                
                    <span class="badge badge-off">Нет в наличии</span>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

