<?php
require_once 'controllers/StudentController.php';

$controller = new StudentController();

$path = $_SERVER['PATH_INFO'] ?? '/';

$routes = [
    '/'    => 'list',
    '/add' => 'add'
];

if (array_key_exists($path, $routes)) {
    $method = $routes[$path];
    $controller->$method();
} else {
    echo "<h1>404 Not Found</h1>";
    echo "The route $path does not exist.";
}
