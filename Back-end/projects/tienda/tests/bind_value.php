<?php

require_once __DIR__ . '/helpers/show_list.php';

function test_bind_value(PDO $conexion) : void
{
    $precioMaximo = 100;
    $categoriaId = 2;

    $stmt = $conexion->prepare(
        'SELECT id, nombre, precio
        FROM productos
        WHERE categoria_id = :categoria
        AND precio < :precio
        ORDER BY precio ASC'
    );

    $stmt->bindValue(':categoria', $categoriaId, PDO::PARAM_INT);
    $stmt->bindValue(':precio', $precioMaximo, PDO::PARAM_STR);
    $stmt->execute();

    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    show_list($productos);
}