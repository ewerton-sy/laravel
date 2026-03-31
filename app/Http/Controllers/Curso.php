<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Curso extends Controller
{
    function show(){
        $cursos = [
           (object) ['nome'=> 'Desenvolvimento de Sistema', 'horario'  => '12h'],
           (object) ['nome'=> 'Administração', 'horario'  => '8h'] //convertando o array em objeto
       ];

       return view('curso', compact('cursos'));
   }
}
