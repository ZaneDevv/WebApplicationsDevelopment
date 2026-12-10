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

    echo '<ul>';

    foreach ($productos as $fila)
        echo '<li>('
            . $fila['id'] . ') '
            . htmlspecialchars($fila['nombre']) . ' - '
            . number_format((float) $fila['precio'], 2, ',', '.')
            . ' €</li>';
    
    echo '</ul>';
}
catch (PDOException $e)
{
    error_log('Error de conexión: ' . $e->getMessage());
    http_response_code(500);
    exit('Error crítico de conexión.');
}