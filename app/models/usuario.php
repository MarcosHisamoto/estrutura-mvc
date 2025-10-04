<?php
namespace App\Models;

class usuario
{
    public function getUserData(){

        return[
            'nome'=> 'Bjorn Lothbrok',
            'idade'=> 33,
            'email'=> 'bjornironside@gmail.com'
        ];
    }
}