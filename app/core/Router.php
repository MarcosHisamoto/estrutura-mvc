<?php

require_once '../app/controller/HomeController.php';
require_once '../app/controller/NoticiasController.php';
require_once '../app/controller/erros/HttpErrorController.php';

class Router {

    public function dispatch($url) {

        $url = trim($url, '/');
        $parts = $url ? explode('/', $url) : [];

        // Controller
        $controllerName = $parts[0] ?? 'Home';
        $controllerName = ucfirst($controllerName) . 'Controller';

        if (!class_exists($controllerName)) {
            $controller = new HttpErrorController();
            $controller->notFound();
            return;
        }

        $controller = new $controllerName();

        // Action
        $actionName = $parts[1] ?? 'index';

        if (!method_exists($controller, $actionName)) {
            $controller = new HttpErrorController();
            $controller->notFound();
            return;
        }

        // Params
        $params = array_slice($parts, 2);

        // Executa ação
        call_user_func_array([$controller, $actionName], $params);
    }
}
