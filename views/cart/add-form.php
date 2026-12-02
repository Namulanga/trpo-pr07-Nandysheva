<?php
/** @var \App\Model\Product $product */
/** @var string $returnTo */
?>

<form method="post" action="/cart/add">
    <input type="hidden" name="product_id" value="<?= $product->id ?>">
    <input type="hidden" name="return_to" value="<?= e($returnTo) ?>">
    <button class="button" type="submit">В корзину</button>
</form>
