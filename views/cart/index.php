<?php
/** @var \App\Model\CartLine[] $lines */
/** @var int $maxQuantity */
/** @var int $count */
/** @var string $total */
?>
<h1>Корзина</h1>

<table class="table cart-table">
    <thead>
        <tr>
            <th>Товар</th>
            <th>Цена</th>
            <th>Количество</th>
            <th>Сумма</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lines as $line): ?>
            <tr>
                <td>
                    <a href="/product?id=<?= $line->product->id ?>"><?= e($line->product->name) ?></a>
                </td>
                <td><?= e($line->product->formattedPrice()) ?></td>
                <td>
                    <form class="inline-form" method="post" action="/cart/update">
                        <input type="hidden" name="product_id" value="<?= $line->product->id ?>">
                        <input type="number" name="quantity" value="<?= $line->quantity ?>"
                               min="1" max="<?= $maxQuantity ?>" required>
                        <button class="button button-small" type="submit">Обновить</button>
                    </form>
                </td>
                <td><?= e($line->formattedTotal()) ?></td>
                <td>
                    <form method="post" action="/cart/remove">
                        <input type="hidden" name="product_id" value="<?= $line->product->id ?>">
                        <button class="link-button" type="submit">Удалить</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="cart-summary">
    <p class="muted">Товаров в корзине: <?= $count ?></p>
    <p class="cart-total">Итого: <?= e($total) ?></p>
</div>

<div class="cart-actions">
    <a href="/catalog">Продолжить покупки</a>
    <form method="post" action="/cart/clear">
        <button class="link-button" type="submit">Очистить корзину</button>
    </form>
</div>
