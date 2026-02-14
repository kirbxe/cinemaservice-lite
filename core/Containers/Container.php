<?php

namespace App\Core\Containers;

use App\Core\Http\Redirect;
use App\Core\Http\Request;
use App\Core\Router\Router;
use App\Core\Session\Session;
use App\Core\Validator\Validator;
use App\Core\View\View;

class Container
{

    public readonly Request $request;
    public readonly Router $router;
    public readonly View $view;

    public readonly Redirect $redirect;
    
    public readonly Validator $validator;
    public readonly Session $session;

    public function __construct()
    {
        $this->registerServices();
    }

    private function registerServices()
    {
        $this->request = Request::createFormGlobals();
        $this->view = new View();
        $this->redirect = new Redirect();
        $this->session = new Session();
        $this->router = new Router($this->view, $this->request, $this->redirect, $this->session);
        $this->validator = new Validator();
        $this->request->setValidator($this->validator);
        
    }
}
