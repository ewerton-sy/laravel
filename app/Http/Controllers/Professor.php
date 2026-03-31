<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Professor extends Controller
{
    function show(){
        $professores = [
           (object) ['nome'=> 'Rodrigo', 'telefone'  => '213'],
           (object) ['nome'=> 'Matheus', 'telefone'  => '542'], //convertando o array em objeto
           (object) ['nome'=> 'Gabriel', 'telefone'  => '768']
       ];

       return view('professor', compact('professores'));
   }
}
