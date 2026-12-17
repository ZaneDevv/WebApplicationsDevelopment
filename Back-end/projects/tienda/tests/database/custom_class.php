<?php

echo '<pre>';

require_once BASE_PATH . 'src/Core/DataBase.php';

use src\Core\DataBase;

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
echo PHP_EOL;

// ----------------------------------------------------------------
// TEST 4
// ----------------------------------------------------------------

echo 'T4. LAST_INSERT_IT & AFFECTED_ROWS' . PHP_EOL;
{
    $db->execute(
        'INSERT INTO categorias (nombre, descripcion) VALUES (:n, :d)',
        [
            ':n' => ['value' => 'Prueba DataBase'],
            ':d' => ['value' => null]
        ]
    );

    $id = $db->last_insert_id();
    echo ($id > 0 ? 'OK' : 'FALLO') . ': lastInsertId = ' . $id . PHP_EOL;
    
    $db->execute(
        'UPDATE categorias SET descripcion = :d WHERE id = :id',
        [
            ':d' => ['value' => 'cambiada'],
            ':id' => ['value' => $id]
        ]
    );
    echo ($db->affected_rows() === 1 ? 'OK' : 'FALLO') . ': UPDATE afectó 1 fila' . PHP_EOL;
    
    $db->execute(
        'UPDATE categorias SET descripcion = :d WHERE id = :id',
        [
            ':d' => ['value' => 'cambiada'],
            ':id' => ['value' => $id]
        ]
    );
    echo ($db->affected_rows() === 0 ? 'OK' : 'FALLO') . ': mismos valores = 0 filas' . PHP_EOL;

    $db->execute(
        'DELETE FROM categorias WHERE id = :id',
        [
            ':id' => ['value' => $id]
        ]
    );
    echo ($db->affected_rows() === 1 ? 'OK' : 'FALLO') . ': DELETE afectó 1 fila' . PHP_EOL;
}
echo PHP_EOL;

// ----------------------------------------------------------------
// TEST 5
// ----------------------------------------------------------------

echo 'T5. TRANSACTIONS' . PHP_EOL;
{
    $db->begin_transaction();
    echo ($db->in_transaction() ? 'OK' : 'FALLO') . ': hay transacción activa' . PHP_EOL;

    $db->execute(
        'INSERT INTO categorias (nombre) VALUES (:n)',
        [
            ':n' => ['value' => 'Temporal']
        ]
    );
    $db->roll_back();
    
    $db->execute(
        'SELECT id FROM categorias WHERE nombre = :n',
        [
            ':n' => ['value' => 'Temporal']
        ]
    );
    echo ($db->fetch_all() === [] ? 'OK' : 'FALLO') . ': rollBack deshizo el INSERT' . PHP_EOL;
    
    $db->begin_transaction();
    $db->execute(
        'INSERT INTO categorias (nombre) VALUES (:n)',
        [
            ':n' => ['value' => 'Confirmada']
        ]
    );
    $db->commit();
    
    $db->execute(
        'SELECT id FROM categorias WHERE nombre = :n',
        [
            ':n' => ['value' => 'Confirmada']
        ]
    );
    echo (count($db->fetch_all()) === 1 ? 'OK' : 'FALLO') . ': commit conservó el INSERT' . PHP_EOL;
    
    $db->execute(
        'DELETE FROM categorias WHERE nombre = :n',
        [
            ':n' => ['value' => 'Confirmada']
        ]
    ); // limpieza
}
echo PHP_EOL;

// ----------------------------------------------------------------
// TEST 6
// ----------------------------------------------------------------

echo 'T6. CLOSING' . PHP_EOL;
{
    $db->close();
    $nueva = DataBase::get_instance();
    
    echo ($nueva !== $db ? 'OK' : 'FALLO') . ': tras close() se crea una instancia nueva' . PHP_EOL;
    
    try
    {
        $db->execute('SELECT 1');
        echo 'FALLO: la instancia cerrada debería lanzar excepción' . PHP_EOL;
    }
    catch (RuntimeException $e)
    {
        echo 'OK: ' . $e->getMessage() . PHP_EOL;
    }
}

echo '</pre>';