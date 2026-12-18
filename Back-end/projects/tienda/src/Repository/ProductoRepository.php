<?php

declare(strict_types = 1);

namespace App\Repositories;

require_once BASE_PATH . 'src/Repository/ProductoRepositoryInterface.php';

use App\Core\DataBase;
use App\Models\Producto;

final class ProductoRepository implements ProductoRepositoryInterface
{
    // -----------------------------------------------------------------------
    // ATTRIBUTES
    // -----------------------------------------------------------------------

    private const string COLUMNAS = 'id, categoria_id, nombre, descripcion, precio, precio_oferta, stock, activo, imagen';

    private DataBase $database;

    // -----------------------------------------------------------------------
    // CONSTRUCTORS
    // -----------------------------------------------------------------------
    
    /**
     * __construct
     *
     * @param ?DataBase $database
     * @return void
     */
    public function __construct(?DataBase $database = null)
    {
        $this->database = $database ?? DataBase::get_instance();
    }

    // -----------------------------------------------------------------------
    // METHODS
    // -----------------------------------------------------------------------

    /**
     * findAllActivos
     *
     * @return array
     */
    public function findAllActivos() : array
    {
        $this->database->execute('SELECT ' . self::COLUMNAS . ' FROM productos WHERE activo = 1 ORDER BY nombre');

        return array_map(
            fn (array $data) : Producto => $this->hidratar($data),
            $this->database->fetch_all()
        );
    }

    /**
     * findById
     *
     * @param int $id
     * @return ?Producto
     */
    public function findById(int $id = 0) : ?Producto
    {
        $this->database->execute(
            'SELECT ' . self::COLUMNAS . ' FROM productos WHERE id = :id',
            [
                ':id' => ['value' => $id]
            ]
        );
        $data = $this->database->fetch_row();

        return is_null($data) ? null : $this->hidratar($data);
    }
    
    /**
     * hidratar
     *
     * @param array $array
     * @return Producto
     */
    private function hidratar(array $array) : Producto
    {
        return new Producto(
            id: (int)$array['id'],
            categoriaId: (int)$array['categoria_id'],
            nombre: $array['nombre'],
            descripcion: $array['descripcion'],
            precio: (string)$array['precio'],
            precioOferta: is_null($array['precio_oferta']) ? null : (string)$array['precio_oferta'],
            stock: (int)$array['stock'],
            activo: (bool)$array['activo'],
            imagen: $array['imagen']
        );
    }
}