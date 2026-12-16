<?php

namespace System\Traits;

trait View
{
    protected function view($dir, $vars = null)
    {
        $dir = str_replace('.', '/', $dir);
        
        if($vars !== null){
            extract($vars);
        }

        $path = 'application/view/' . $dir . '.php';

        if(file_exists($path)){
            require_once $path;
        } else {
            echo 'This view `' . $dir . '` not exists';
        }
    }   
}