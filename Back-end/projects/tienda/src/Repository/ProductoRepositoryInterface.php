<?php

declare(strict_types = 1);

namespace App\Repositories;

use App\Models\Producto;

interface ProductoRepositoryInterface
{
    function findAllActivos() : array;
    function findById(int $id) : ?Producto;
}