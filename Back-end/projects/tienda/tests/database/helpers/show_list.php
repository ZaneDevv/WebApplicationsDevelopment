<?php

function show_list(array &$array) : void
{
    echo '<ul>';

    foreach ($array as $fila)
        echo '<li>('
            . $fila['id'] . ') '
            . htmlspecialchars($fila['nombre']) . ' - '
            . number_format((float) $fila['precio'], 2, ',', '.')
            . ' €</li>';
    
    echo '</ul>';
}