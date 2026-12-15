<?php

require_once __DIR__ . '/query.php';
require_once __DIR__ . '/bind_value.php';
require_once __DIR__ . '/bind_param.php';

$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_DATABASE . ';charset=' . DB_CHARSET;
$opciones = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try
{
    $conexion = new PDO($dsn, DB_USER, DB_PASSWORD, $opciones);
    test_bind_param($conexion);
}
catch (PDOException $e)
{
    error_log('Error de conexión: ' . $e->getMessage());
    http_response_code(500);
    exit('Error crítico de conexión.');
}