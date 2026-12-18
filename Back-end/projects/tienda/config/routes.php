<?php

declare(strict_types = 1);

use App\Core\Router;

//Router::add('GET', '/', [App\Controllers\ListaProductosController::class, 'mostrarProductosActivos']);
Router::add('GET', '/', [App\Controllers\LoginController::class, 'showLogin']);
Router::add('GET', '/details/:id', [App\Controllers\ProductoController::class, 'showProductDetails']);
