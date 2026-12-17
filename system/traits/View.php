<?php

namespace System\Traits;

use Exception;

trait View
{
    protected function view(string $view, $vars = null)
    {
        $view = str_replace('.', '/', $view);
        $path = 'application/view/' . $view . '.php';

        if (!file_exists($path)) {
            return 'This view `' . $view . '` not exists';
        }

        if ($vars !== null)
            extract($vars);

        include $path;
    }

    protected function asset(string $url)
    {
        global $base_url;
        $path =  $base_url . 'public/' . $url;
        return $path;
    }

    protected function url(string $url)
    {
        global $base_url;
        $url = ltrim($url, '/');
        $path = $base_url . $url;
        return $path;
    }

    protected function include(string $view, $vars = null)
    {
        $view = str_replace('.', '/', $view);
        $path = 'application/view/' . $view . '.php';

        if (!file_exists($path)) {
            return 'This view `' . $view . '` not exists';
        }
        
        if ($vars !== null)
            extract($vars);

        include $path;
    }
}
