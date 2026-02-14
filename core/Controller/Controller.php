<?php

namespace App\Core\Controller;

use App\Core\Http\Redirect;
use App\Core\Http\Request;
use App\Core\Session\Session;
use App\Core\View\View;

abstract class Controller 
{

    private View $view;
    private Request $request;
    private Redirect $redirect;
    private Session $session;

    public function view(string $name){
        $this->view->page($name);
    }


    public function setView(View $view) {

        $this->view = $view;

    }


    public function request()
    {
        return $this->request;
    }

  
    public function setRequest(Request $request)
    {
        $this->request = $request;
    }
    public function setRedirect(Redirect $redirect){

            $this->redirect = $redirect;

        }
    
    public function redirect(string $url)
    {
        $this->redirect->to($url);
    }

    public function session() {

       return $this->session;

    }

    public function setSession(Session $session){
        $this->session = $session;
    }



    

}
