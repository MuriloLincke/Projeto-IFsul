<?php

namespace App\Http\Controllers;

class CursoController extends Controller
{
    public function index(){
        $cursos = [
            [
                "id"=> 1,
                "titulo" => "curso 1",
                "preco" => 100,
            ],

            [
                "id"=> 2,
                "titulo" => "curso 2",
                "preco" => 200,
            ],
            
            [
                "id"=> 3,
                "titulo" => "curso 3",
                "preco" => 300,
            ],
            
            [
                "id"=> 4,
                "titulo" => "curso 4",
                "preco" => 400,
            ],
            

        ];
        return view("cursos") -> with ("cursos", $cursos);
    }

    public function show(int $id){
        $cursos = [
            [
                "id"=> 1,
                "titulo" => "curso 1",
                "preco" => 100,
            ],

            [
                "id"=> 2,
                "titulo" => "curso 2",
                "preco" => 200,
            ],
            
            [
                "id"=> 3,
                "titulo" => "curso 3",
                "preco" => 300,
            ],
            
            [
                "id"=> 4,
                "titulo" => "curso 4",
                "preco" => 400,
            ],
            

        ];

        $CursoEscolhido = null;

        foreach($cursos as $curso){
            if($id === $curso["id"]){
                $CursoEscolhido = $curso;
            }
        }

        return view("CursoDetail")->with ("curso",$CursoEscolhido);

    }

    
}
