<?php 

namespace Application\Controllers;

class Home extends Controller
{
    public function index()
    {
        $productName = 'PC';
        $this->view("app.index", compact('productName'));
    }

    public function show($id)
    {
        echo 'id: ' . $id;
    }
}