<?php

namespace App\Core\View;

use App\Core\Exceptions\ComponentNotFoundExceptions;
use App\Core\Exceptions\ViewNotFoundException;

class View
{


    public function page(string $pageName)
    {

       
        $file_path = APP_PATH . "/views/pages/$pageName.php";


        if(!file_exists($file_path)){

           throw new ViewNotFoundException("View $pageName not found");

        }

        extract(['view' => $this]);
        include_once $file_path;


        
    }

    public function component(string $componentName)
    {

        $component_path = APP_PATH . "/views/components/$componentName.php";

        if(!file_exists($component_path)){

            echo "Component $componentName not found";

        }

        include_once $component_path;
       
    }
}
