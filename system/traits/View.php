<?php

namespace System\Traits;

trait View
{
    protected function view(string $view, $vars = null)
    {
        $view = str_replace('.', '/', $view);
        
        if($vars !== null){
            extract($vars);
        }

        $path = 'application/view/' . $view . '.php';

        if(file_exists($path)){
            require_once $path;
        } else {
            echo 'This view `' . $view . '` not exists';
        }
    }   
}