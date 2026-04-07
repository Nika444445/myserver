<?php

class Route
{
    static function getRoute($route)
    {

        if ($route === '/myserver/get' || $route === '/myserver') {
            require __DIR__ . '/get.php';
        } elseif ($route === '/myserver/post') {
            require __DIR__ . '/post.php';
        } else {
            require __DIR__ . '/404.php';
        }
    }
}
