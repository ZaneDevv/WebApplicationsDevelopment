<?php if (isset($products) && !empty($products)): ?>
    <ul>
        <?php foreach ($products as $product): ?>
            <li>
                <a href="/details/<?= $product->id ?>">
                    <?= $product->nombre  ?>: &pound;<?= $product->precioFinal() ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>