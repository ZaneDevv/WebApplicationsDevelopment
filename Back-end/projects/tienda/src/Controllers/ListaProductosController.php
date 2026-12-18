<?php

declare(strict_types = 1);

namespace App\Controllers;

require_once BASE_PATH . '/src/Repository/ProductoRepository.php';

use App\Core\Pages;
use App\Repositories\ProductoRepository;

final class ListaProductosController extends Controller
{
    // ------------------------------------------------------------------
    // METHODS
    // ------------------------------------------------------------------

    public function mostrarProductosActivos() : void
    {
        $this->pages->render('products/list', [
            'products' => (new ProductoRepository())->findAllActivos()
        ]);
    }
}