<?php

namespace App\Core;

class Controller{
    public function view($view, $data = []){
        extract($data);
        $viewFile = __DIR__ . '/../views' . $view . '.php';*

        if(file_exists($viewFile)){
            require_once $viewFile;
        }
        else{
            die("view does not exist :" . $view);
        }
    }
    public function redirect($url){
        header("location: ". $url);
        exit();
    }
}


?>