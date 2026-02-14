<?php

namespace App\Controllers;

use App\Core\Controller\Controller;
use App\Core\Http\Redirect;
use App\Core\Http\Redirect\To;
use App\Core\Validator\Validator;

class MovieController extends Controller
{

    public function index()
    {

        $this->view('movies');
    }

    public function addPage()
    {

        $this->view('admin/movies/add');
    }

    public function storeMovie()
    {
        $validation = $this->request()->validate([
            'name' => ['required', 'min:3', 'max:15']
        ]);
        if (!$validation) {
            foreach($this->request()->errors() as $field => $error){

                $this->session()->set($field, $error);

            };
            
            $this->redirect('/admin/movies/add');
        }
        dd('Validation passed');

    }
}
