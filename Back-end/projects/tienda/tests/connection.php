<?php

$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_DATABASE . ';charset=' . DB_CHARSET;
$opciones = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try
{
    $conexion = new PDO($dsn, DB_USER, DB_PASSWORD, $opciones);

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
catch (PDOException $e)
{
    error_log('Error de conexión: ' . $e->getMessage());
    http_response_code(500);
    exit('Error crítico de conexión.');
}