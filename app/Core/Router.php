<?php

namespace App\Core;

class Router{
    protected $routes = [];

    public function __construct()
    {
        $this->routes = [
            'GET'=>[],
            'POST' => []
        ];
        $this->defineRoutes();
    }
    public function add($method, $path, $controller, $action)
    {
        $this->routes[$method][$path] = ['controller'=>$controller , 'action'=>$controller];
    }
    private function defineRoutes(){
        $this->add('GET', '/', 'AuthController', 'login');
        $this->add('GET', '/login', 'AuthController', 'login');
        $this->add('POST', '/login', 'AuthController', 'loginPost');
        $this->add('GET', '/register', 'AuthController', 'register');
        $this->add('POST', '/register', 'AuthController', 'registerPost');
        $this->add('GET', '/logout', 'AuthController', 'logout');


        $this->add('GET', '/student/dashboard', 'studentController', 'dashboard');
        $this->add('GET', '/student/course/{id}', 'studentController', 'course');
        $this->add('GET', '/student/enroll/{id}', 'StudentController', 'enroll');
    }
    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri =parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $uri = trim($uri, '/');
        $uri = '/' . $uri;
    }
}


?>