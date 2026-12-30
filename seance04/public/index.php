<?php
require __DIR__ . '/../src/config.php';
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/actions.php';
require __DIR__ . '/../src/router.php';

$routes = require __DIR__ . '/../src/routes.php';

repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);
ecrireLog($_SERVER['REQUEST_METHOD'], chemin_courant(), http_response_code(), LOG_FILE);