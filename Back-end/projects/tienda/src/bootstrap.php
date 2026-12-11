<?php

declare(strict_types = 1);

// ----------------------------------------------------------
// SET CODE UP
// ----------------------------------------------------------

define('BASE_PATH', __DIR__ . '/../');


require_once BASE_PATH . '/autoloader.php';
require_once BASE_PATH . '/config/config.php';
require_once BASE_PATH . '/config/routes.php';
require_once BASE_PATH . '/config/database_credentials.php';

require_once __DIR__ . '/../tests/custom_class.php';

//Core\Router::dispatch();