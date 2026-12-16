<?php

namespace System\Traits;

trait Redirect
{
    protected function redirect(string $url)
    {
        $protocol = strtolower($_SERVER['SERVER_PROTOCOL']) . '://';
        header('Location: ' . $protocol . $_SERVER['HTTP_HOST'] . '/mvc/' . $url);
        exit;
    }

    protected function back()
    {
        $http_referer = $_SERVER['HTTP_REFERER'];
        
        if (!empty($http_referer)) {
            header('Location: ' . $http_referer);
            exit;
        } else {
            echo 'Route not found';
        }
    }
}
