<?php

declare(strict_types = 1);

namespace src\Repositories;

use src\Models\Producto;

interface ProductoRepositoryInterface
{
    function findAllActivos() : array;
    function findById(int $id) : ?Producto;
}