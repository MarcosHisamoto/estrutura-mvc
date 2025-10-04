<?php
namespace App\Core;

use App\Controller\HomeController;
use App\controller\errors\HttpErrorController;


class Router {

    public function dispatch($url) {

        $url = trim($url, '/');
        $parts = $url ? explode('/', $url) : [];

        // Controller
        $controllerName = $parts[0] ?? 'Home';
        $controllerName = 'App\Controller\\' .ucfirst($controllerName) . 'Controller';

        $actionName = $parts[1] ?? 'index';
       // dd($actionName, $controllerName, $parts, $url);

        if (!class_exists($controllerName)) {
            $controller = new HttpErrorController();
            $controller->notFound();
            return;
        }

        $controller = new $controllerName();

       
      

        if (!method_exists($controller, $actionName)) {
            $controller = new HttpErrorController();
            $controller->notFound();
            return;
        }

        // Params
        $params = array_slice($parts, 2);
       // dd($params);

        // Executa ação
        call_user_func_array([$controller, $actionName], $params);
    }
}
