<?php

use Core\DataBase;

echo '<pre>';

// ----------------------------------------------------------------
// TEST 1
// ----------------------------------------------------------------

echo 'T1. ARE THE TWO DATABASES DIFFERENT?' . PHP_EOL;
try
{
    $database1 = DataBase::get_instance();
    $database2 = DataBase::get_instance();
    
    echo ($database1 === $database2 ? 'They\'re the same' : 'They\'re different') . PHP_EOL;
}
catch (RuntimeException $exception)
{
    $reason = is_null($exception->getPrevious()) ? '' : get_class($exception->getPrevious());

    echo 'Failed: ' . $exception->getMessage();
    
    if (!empty($reason))
        echo ' => (reason: ' . $reason . ')';

    echo PHP_EOL;
}

echo PHP_EOL;

// ----------------------------------------------------------------
// TEST 2
// ----------------------------------------------------------------

echo 'T2. EXECUTING QUERIES PROPERLY' . PHP_EOL;
{
    $db = DataBase::get_instance();
    $db->execute('SELECT id, nombre FROM categorias WHERE id = :id', [':id' => ['value' => 1]]);
    echo 'OK: execute() con parámetros no lanzó excepción' . PHP_EOL;
    try
    {
        $db->execute('SELECT * FROM tabla_que_no_existe');
        echo 'FALLO: debería lanzar PDOException' . PHP_EOL;
    }
    catch (PDOException $e)
    {
        echo 'OK: PDOException capturada (la clase no la oculta)' . PHP_EOL;
    }

    try
    {
        $db->execute('SELECT id FROM categorias WHERE id = :x', [':x' => 5]); // formato incorrecto
        echo 'FALLO: debería lanzar InvalidArgumentException' . PHP_EOL;
    }
    catch (InvalidArgumentException $e)
    {
        echo 'OK: formato de parámetros validado' . PHP_EOL;
    }
}
echo PHP_EOL;

// ----------------------------------------------------------------
// TEST 3
// ----------------------------------------------------------------

echo 'T3. EXECUTING QUERIES PROPERLY' . PHP_EOL;
{
    $db->execute('SELECT id, nombre FROM categorias ORDER BY id');
    $categorias = $db->fetch_all();
    
    echo (count($categorias) >= 3 ? 'OK' : 'FALLO') . ': fetchAll devuelve las categorías' . PHP_EOL;
    echo (isset($categorias[0]['nombre']) ? 'OK' : 'FALLO') . ': las filas son arrays asociativos' . PHP_EOL;
    echo ($db->fetch_all() === [] ? 'OK' : 'FALLO') . ': sin consulta activa devuelve []' . PHP_EOL;
    
    $db->execute('SELECT id FROM categorias ORDER BY id');
    $n = 0;
    
    while ($db->fetch_row() !== null)
        $n++;
    
    echo ($n === count($categorias) ? 'OK' : 'FALLO') . ': fetchRow recorre todas las filas' . PHP_EOL;
}
echo '</pre>';