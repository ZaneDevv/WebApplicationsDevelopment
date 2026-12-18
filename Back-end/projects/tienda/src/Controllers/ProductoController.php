<?php

namespace App\Controllers;

require_once BASE_PATH . '/src/Repository/ProductoRepository.php';

use App\Repositories\ProductoRepository;

final class ProductoController extends Controller
{
    // ------------------------------------------------------------------
    // METHODS
    // ------------------------------------------------------------------

    public function showProductDetails(int $id) : void
    {
        $this->pages->render('products/details', [
            'product' => (new ProductoRepository())->findById($id)
        ]);
    }
}