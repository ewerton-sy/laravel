<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Aluno extends Controller
{
    function show(){
         $alunos = [
            (object) ['nome'=> 'Guilherme', 'telefone'  => '123', 'email' => 'guilhermescosta36@gmail.com'],
            (object) ['nome'=> 'Gustavo', 'telefone'  => '456', 'email' => 'gustavoribeiro@gmail.com'], //convertando o array em objeto
            (object) ['nome'=> 'Carlos', 'telefone'  => '789', 'email' => 'carlospedro@gmail.com']
        ];

        return view('aluno', compact('alunos'));
    }
}
