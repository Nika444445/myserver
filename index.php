<?php

include_once __DIR__ . '/Route.php';

// Определяем метод запроса
$method = $_SERVER['REQUEST_METHOD'];

// Получаем путь без query-параметров
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Передаём роутеру
Route::getRoute($uri);
?>