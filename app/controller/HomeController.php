<?php

namespace App\Controller;

use App\Core\Controller;
use App\Models\usuario;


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