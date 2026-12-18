<?php

namespace App\Controllers;

require_once BASE_PATH . '/src/Repository/ProductoRepository.php';

use App\Core\Pages;
use App\Repositories\ProductoRepository;

final class ProductoController
{
    // ------------------------------------------------------------------
    // ATTRIBUTES
    // ------------------------------------------------------------------

    private Pages $pages;

    // ------------------------------------------------------------------
    // CONSTRUCTORS
    // ------------------------------------------------------------------

    public function __construct()
    {
        $this->pages = new Pages();
    }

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