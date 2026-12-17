<?php

declare(strict_types = 1);

// ----------------------------------------------------------
// SET CODE UP
// ----------------------------------------------------------

define('BASE_PATH', __DIR__ . '/../');

require_once BASE_PATH . 'vendor/autoload.php';

require_once BASE_PATH . 'config/config.php';
require_once BASE_PATH . 'config/routes.php';

$dotenv = Dotenv\Dotenv::createImmutable(BASE_PATH);
$dotenv->safeLoad();
$dotenv->required(['DB_HOST', 'DB_USER', 'DB_PASSWORD', 'DB_DATABASE']);

require_once BASE_PATH . 'tests/repositories/product_repository.php';

//Core\Router::dispatch();