<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InicioController extends Controller
{
    public function index()
    {
        $nombreProyecto = 'ultrastream';

        $descripcion = 'App desarrollada con Laravel para organizar las categorías de productos.';

        $modulos = [
            'Categorías',
            'Productos',
            'Usuarios'
        ];

        return view('inicio', [
            'nombreProyecto' => $nombreProyecto,
            'descripcion' => $descripcion,
            'modulos' => $modulos
        ]);
    }
}
