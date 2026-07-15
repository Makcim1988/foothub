<?php 

namespace Core;

class App {
    public function __construct() {

        $routes = 'Resourses/Routes/routes.php';

        if(file_exists($routes)) {
            require_once $routes;
        } else {
            echo 'Файл с маршрутами не найден!';
        }

        //$url = $_SERVER['REQUEST_URI']; 
        $url = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

        if(isset($routes[$url])) {
            $controllerName = $routes[$url]['controller'];
            $controllerClass = 'App\\Controllers\\' . $controllerName;
            $methodName = $routes[$url]['method'];

            require_once 'App/Controllers/' . $routes[$url]['controller'] . '.php';

            $controller = new $controllerClass;
        } else {
            http_response_code(404);
            /*include __DIR__ . '/../Resourses/Views/Headers/header.php';
            include __DIR__ . '/../Resourses/Views/404.php';
            include __DIR__ . '/../Resourses/Views/Footers/footer.php';
            exit;*/
            $controllerName = $routes['/error']['controller'];
            $controllerClass = 'App\\Controllers\\' . $controllerName;
            $methodName = $routes['/error']['method'];
            
            require_once 'App/Controllers/' . $routes['/error']['controller'] . '.php';

            $controller = new $controllerClass;
        }

        call_user_func(array($controller, $methodName));
    }
}