<?php

require_once __DIR__ . '/../app/DI/ContainerBuilder.php';
require_once __DIR__ . '/../app/Controllers/HomeController.php';
require_once __DIR__ . '/../app/Controllers/ProductController.php';

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$cleanPath = rtrim(preg_replace('#^/index\.php#', '', $path), '/') ?: '/';

$builder = new ContainerBuilder();
$container = $builder->build();

$controllers = [
    $container->get(HomeController::class),
    $container->get(ProductController::class),
];

foreach ($controllers as $controller) {
    $controller->handle($method, $cleanPath);
}

http_response_code(404);
require __DIR__ . '/../views/pages/404.php';
