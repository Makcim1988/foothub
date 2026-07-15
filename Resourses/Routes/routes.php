<?php

$routes = [
    '' => ['controller' => 'MainController', 'method' => 'index'],
    '/' => ['controller' => 'MainController', 'method' => 'index'],
    '/england' => ['controller' => 'MainController', 'method' => 'england'],
    '/germany' => ['controller' => 'MainController', 'method' => 'germany'],
    '/spain' => ['controller' => 'MainController', 'method' => 'spain'],
    '/italy' => ['controller' => 'MainController', 'method' => 'italy'],
    '/france' => ['controller' => 'MainController', 'method' => 'france'],
    '/world' => ['controller' => 'MainController', 'method' => 'world'],
    '/england/news' => ['controller' => 'MainController', 'method' => 'news'],
    '/germany/news' => ['controller' => 'MainController', 'method' => 'news'],
    '/spain/news' => ['controller' => 'MainController', 'method' => 'news'],
    '/italy/news' => ['controller' => 'MainController', 'method' => 'news'],
    '/france/news' => ['controller' => 'MainController', 'method' => 'news'],
    '/world/news' => ['controller' => 'MainController', 'method' => 'news'],
    '/admin' => ['controller' => 'MainController', 'method' => 'admin'],
    '/error' => ['controller' => 'MainController', 'method' => 'error'],
];

return $routes;