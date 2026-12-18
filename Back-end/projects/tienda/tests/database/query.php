<?php

function test_query(PDO $conexion) : void
{
    try
    {
        $stmt = $conexion->query('SELECT nombre, precio FROM productos WHERE precio < 500');
        
        echo '<ul>';

        foreach ($stmt as $fila)
            echo '<li>' . htmlspecialchars($fila['nombre']) . ' - ' . number_format((float) $fila['precio'], 2, ',', '.') . ' €</li>';
        
        echo '</ul>';
    }
    catch (PDOException $e) {
        error_log('Error en la consulta: ' . $e->getMessage());
        echo 'No se pudo cargar el catálogo.';
    }
}