<?php if (isset($product)): ?>
    <img alt="Imagen de <?= $product->nombre ?>" href="<?= $product->imagen ?>">
    <h2><?= $product->nombre ?></h2>
    <p><?= $product->descripcion ?></p>

    <ul>
        <?php if ($product->enOferta()): ?>
            <li>Precio: <?= $product->precioFinal() ?> <s>(<?= $product->precio ?>)</s></li>
        <?php else: ?>
            <li>Precio: <?= $product->precio ?></li>
        <?php endif; ?>
        <li>Stock: <?= $product->stock ?></li>
        <?php if (!is_null($product->createdAt) && !empty($product->createdAt)): ?>
            <li>Creado: <?= $product->createdAt ?></li>
        <?php endif; ?>
    </ul>
<?php endif; ?>