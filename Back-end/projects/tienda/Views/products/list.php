<?php
    use App\Core\TextFormatter;
?>

<?php if (isset($products) && !empty($products)): ?>
    <ul>
        <?php foreach ($products as $product): ?>
            <li>
                <a href="/details/<?= $product->id ?>">
                    <?= TextFormatter::formatForHtml($product->nombre)  ?>: &pound;<?= $product->precioFinal() ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>