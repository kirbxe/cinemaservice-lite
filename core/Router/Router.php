<?php

namespace App\Core\Router;

use App\Core\Controller\Controller;
use App\Core\Http\Redirect;
use App\Core\Http\Request;
use App\Core\Session\Session;
use App\Core\View\View;

class Router
{
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];
    public function __construct(private View $view, private Request $request, private Redirect $redirect, private Session $session)
    {
        $this->initRoutes();
    }
    private function findRoute(string $uri, string $method): Route|false{
        if(!isset($this->routes[$method][$uri])){
            return false;
        }

        return $this->routes[$method][$uri];

    }

    private function notFound() {
        echo '404 | Not Found';
        exit;

    }

    public function dispatch(string $uri, string $method) {

        $route = $this->findRoute($uri, $method);
        if(! $route){
            $this->notFound();
        }

        if(is_array($route->getAction())){

            [$controller, $action] = $route->getAction(); 
            $controller = new $controller();

            /** @var Controller $controller */
            call_user_func([$controller, 'setView'], $this->view); 
            call_user_func([$controller, 'setRequest'], $this->request);
            call_user_func([$controller, 'setRedirect'], $this->redirect);
            call_user_func([$controller,'setSession'], $this->session);
            call_user_func([$controller, $action]);
           
        }else{

          call_user_func($route->getAction());

        }
    }

    private function getRoutes() {

        return require_once APP_PATH . '/config/routes.php';

    }
    private function initRoutes() {

        $routes = $this->getRoutes();

        foreach($routes as $route) {
            $this->routes[$route->getMethod()][$route->getUri()] = $route;
        }
        /**
         * @return Route[]
         */

    }

}
