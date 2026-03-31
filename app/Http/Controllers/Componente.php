<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Componente extends Controller
{
    function show(){
        $componentes = [
           (object) ['nome'=> 'PW', 'horario'  => '16h'],
           (object) ['nome'=> 'BD', 'horario'  => '9h'] //convertando o array em objeto
       ];

       return view('componente', compact('componentes'));
   }
}
