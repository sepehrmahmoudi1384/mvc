<?php

namespace System\Bootstrap;

class Autoload
{
    public function autoloader()
    {
        spl_autoload_register(function ($className) {
            $classNameArray = explode('\\', $className);

            for ($i = 0; $i < count($classNameArray) - 1; $i++) {
                $classNameArray[$i] = lcfirst($classNameArray[$i]);
            }

            require implode(DIRECTORY_SEPARATOR, $classNameArray) . '.php';
        });
    }
}
