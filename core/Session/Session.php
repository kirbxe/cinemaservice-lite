<?php

namespace App\Core\Session;

class Session
{

    public function __construct()
    {
        session_start();
    }

    public function set(string $key, $value){

        $_SESSION[$key] = $value;

    }

    public function get(string $key) {
        return $_SESSION[$key] ?? null;
    }

    public function has(string $key) {

        unset($_SESSION[$key]);

    }
    public function destroy(){

        session_destroy();

    }

    public function remove(string $key){

        unset($_SESSION[$key]);

    }

    public function getFlash(string $key, $default = null) {
        
        $value = $this->get($key);
        $this->remove($key);

        return $value;
    }


}
