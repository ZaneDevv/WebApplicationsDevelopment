<?php
    use App\Core\TextFormatter;
?>

<?php if (isset($product)): ?>
    <img alt="Imagen de <?= TextFormatter::formatForHtml($product->nombre) ?>" href="<?= TextFormatter::formatForHtml($product->imagen) ?>">
    <h2><?= TextFormatter::formatForHtml($product->nombre) ?></h2>
    <p><?= TextFormatter::formatForHtml($product->descripcion) ?></p>

    <ul>
        <?php if ($product->enOferta()): ?>
            <li>Precio: <?= $product->precioFinal() ?> <s>(<?= $product->precio ?>)</s></li>
        <?php else: ?>
            <li>Precio: <?= $product->precio ?></li>
        <?php endif; ?>
        <li>Stock: <?= $product->stock ?></li>
        <?php if (!is_null($product->createdAt) && !empty($product->createdAt)): ?>
            <li>Creado: <?= TextFormatter::formatForHtml($product->createdAt) ?></li>
        <?php endif; ?>
    </ul>
<?php endif; ?>