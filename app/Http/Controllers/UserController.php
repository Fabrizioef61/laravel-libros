<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function usuarios(){

        $usuarios = User::all(); //Trae todos los usuarios

        return view('usuarios', ['usuarios' => $usuarios]);
    }
    
}
?>