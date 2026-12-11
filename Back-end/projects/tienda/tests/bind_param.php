<?php

require_once __DIR__ . '/helpers/show_list.php';

function test_bind_param(PDO $conexion) : void
{
    $categoriaId = 1;
    $stmt = $conexion->prepare(
        'SELECT id, nombre, precio
        FROM productos
        WHERE categoria_id = :categoria'
    );

    // Vinculamos la variable por referencia.
    $stmt->bindParam(':categoria', $categoriaId, PDO::PARAM_INT);

    // Primera consulta: categoría 1 (Portátiles).
    $stmt->execute();
    $portatiles = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Cambiamos el valor de la variable.
    $categoriaId = 2;
    
    // Segunda consulta: categoría 2 (Periféricos).
    $stmt->execute();
    $perifericos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    show_list($portatiles);
    show_list($perifericos);
}