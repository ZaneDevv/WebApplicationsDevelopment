<?php

declare(strict_types = 1);

require_once BASE_PATH . 'src/Repository/ProductoRepositoryInterface.php';
require_once BASE_PATH . 'src/Repository/ProductoRepository.php';

require_once BASE_PATH . 'src/Core/DataBase.php';

$repo = new src\Repositories\ProductoRepository();
$productos = $repo->findAllActivos();

echo '<pre>';

echo (count($productos) >= 6 ? 'OK' : 'FALLO') . ': hay al menos 6 productos activos' . PHP_EOL;
echo ($productos[0] instanceof src\Models\Producto ? 'OK' : 'FALLO') . ': devuelve objetos Producto' . PHP_EOL;
echo (is_string($productos[0]->precio) ? 'OK' : 'FALLO') . ': el DECIMAL llega como string' . PHP_EOL;

$uno = $repo->findById($productos[0]->id);

echo ($uno !== null && $uno->nombre === $productos[0]->nombre ? 'OK' : 'FALLO') . ': findById encuentra el producto' . PHP_EOL;
echo ($repo->findById(999999) === null ? 'OK' : 'FALLO') . ': un id inexistente devuelve null' . PHP_EOL;

echo '</pre>';