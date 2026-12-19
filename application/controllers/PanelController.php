<?php 

namespace Application\Controllers;

class PanelController extends Controller
{
    public function index()
    {
        return $this->view('panel.index');
    }
}