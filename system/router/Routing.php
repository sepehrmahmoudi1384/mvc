<?php

namespace System\Router;

use ReflectionMethod;

class Routing
{
    private array $current_route;

    public function __construct()
    {
        global $current_route;
        $this->current_route = explode('/', $current_route);
    }

    public function run()
    {
        // set default controller for '/' route
        if (count($this->current_route) === 1 && $this->current_route[0] === '') {
            $this->current_route[0] = 'home';
        }

        // Controller file path
        $path = 'application/controllers/' . ucfirst($this->current_route[0]) . 'Controller.php';

        if (!file_exists($path)) {
            echo '404 - File not exist';
            exit;
        }

        // detect method name, considered index if not specified
        if (count($this->current_route) == 1) {
            $method = 'index';
        } else {
            $method = $this->current_route[1];
        }

        // full-qualified class name
        $class = "Application\\Controllers\\" . ucfirst($this->current_route[0]) . 'Controller';
        $object = new $class();

        if (method_exists($object, $method)) {
            // extract method information
            $reflection = new ReflectionMethod($class, $method);
            $parameter_count = $reflection->getNumberOfParameters();

            // if all method parameters present
            if ($parameter_count <= count(array_slice($this->current_route, 2))) {
                call_user_func_array([$object, $method], array_slice($this->current_route, 2));
            } else {
                echo '404 - Parameter error';
            }
        } else {
            echo '404 - Method not exist';
        }
    }
}
