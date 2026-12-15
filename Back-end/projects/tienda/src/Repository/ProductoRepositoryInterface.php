<?php

declare(strict_types = 1);

namespace Repositories;

use Models\Producto;

interface ProductoRepositoryInterface
{
    function findAllActivos() : array;
    function findById(int $id) : ?Producto;
}