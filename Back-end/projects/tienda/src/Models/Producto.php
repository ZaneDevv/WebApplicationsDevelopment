<?php

declare(strict_types = 1);

namespace src\Models;

final class Producto
{
    // -----------------------------------------------------------------------
    // CONSTRUCTORS
    // -----------------------------------------------------------------------

    public function __construct(
        public private(set) ?int $id = null,
        public private(set) int $categoriaId = 0,
        public private(set) string $nombre = '',
        public private(set) ?string $descripcion = null,
        public private(set) string $precio = '0',
        public private(set) ?string $precioOferta = null,
        public private(set) int $stock = 0,
        public private(set) bool $activo = false,
        public private(set) ?string $imagen = null,
        public private(set) string $createdAt = ''
    )
    {   
    }

    // -----------------------------------------------------------------------
    // METHODS
    // -----------------------------------------------------------------------

    /**
     * final_price
     *
     * @return string
     */
    public function precioFinal() : string
    {
        return $this->enOferta() ? $this->precioOferta : $this->precio;
    }

    /**
     * is_off
     *
     * @return bool
     */
    public function enOferta() : bool
    {
        return !is_null($this->precioOferta);
    }
}