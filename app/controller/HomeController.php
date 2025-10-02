<?php
require_once __DIR__.'/../core/Controller.php';
require_once __DIR__.'/../models/Usuario.php';


class HomeController extends Controller
{

    public function index()
    {
       $usuario = new Usuario();
       $data = $usuario-> getUserData();

         $this->view('Home/index',$data);
        
    }
    public function contact(){
      $this->view('Home/contact');
    }
}