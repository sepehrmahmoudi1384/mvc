<?php

session_start();

require 'system/config.php';

require 'system/bootstrap/Autoload.php';
$autoload = new System\Bootstrap\Autoload();
$autoload->autoloader();

$router = new \System\Router\Routing();
$router->run();