<?php if (isset($products) && !empty($products)): ?>
    <ul>
        <?php foreach ($products as $product): ?>
            <li><?= $product->nombre  ?>: &pound;<?= $product->precioFinal() ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>