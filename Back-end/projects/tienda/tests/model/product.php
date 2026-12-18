<?php

require_once BASE_PATH . 'src/Models/Producto.php';

use App\Models\Producto;

echo '<pre>';

$p = new Producto(null, 1, 'Prueba', null, '10.00', '8.50', 3);
echo ($p->precioFinal() === '8.50' && $p->enOferta() ? 'OK' : 'FALLO') . ': con oferta' . PHP_EOL;

$q = new Producto(null, 1, 'Prueba', null, '10.00', null, 3);
echo ($q->precioFinal() === '10.00' && !$q->enOferta() ? 'OK' : 'FALLO') . ': sin oferta' . PHP_EOL;

echo '</pre>';