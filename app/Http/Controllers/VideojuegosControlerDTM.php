<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VideojuegosControlerDTM extends Controller
{
    private $videojuegos = [
    [
        'id' => 1,
        'nombre' => 'The Witcher 3: Wild Hunt',
        'plataforma' => 'PC',
        'precio' => 29.99
    ],
    [
        'id' => 2,
        'nombre' => 'God of War Ragnarök',
        'plataforma' => 'PlayStation',
        'precio' => 59.99
    ],
    [
        'id' => 3,
        'nombre' => 'Halo Infinite',
        'plataforma' => 'Xbox',
        'precio' => 39.99
    ],
    [
        'id' => 4,
        'nombre' => 'The Legend of Zelda: Tears of the Kingdom',
        'plataforma' => 'Nintendo Switch',
        'precio' => 59.99
    ],
    [
        'id' => 5,
        'nombre' => 'Cyberpunk 2077',
        'plataforma' => 'PC',
        'precio' => 34.99
    ],
    [
        'id' => 6,
        'nombre' => 'Spider-Man 2',
        'plataforma' => 'PlayStation',
        'precio' => 69.99
    ],
    [
        'id' => 7,
        'nombre' => 'Forza Horizon 5',
        'plataforma' => 'Xbox',
        'precio' => 49.99
    ],
    [
        'id' => 8,
        'nombre' => 'Mario Kart 8 Deluxe',
        'plataforma' => 'Nintendo Switch',
        'precio' => 44.99
    ],
    [
        'id' => 9,
        'nombre' => 'Minecraft',
        'plataforma' => 'PC',
        'precio' => 19.99
    ],
    [
        'id' => 10,
        'nombre' => 'The Last of Us Part II',
        'plataforma' => 'PlayStation',
        'precio' => 39.99
    ]
];

    public function index(){
        $videojuegos = videojuegos::all();

        return view('videojuegos.index', compact('videojuegos'));
    }
    public function show($id){
        $videojuegos = videojuegos::find($id);

        if($videojuegos){
            return response('El videojuegos dicho no aparece', 404);
        }

        return view('videojuegos.show', compact('videojuegos'));
    }

    public function plataformas(Request $request) 
    { 
    // Recogemos el parámetro categoria de la URL 
    $plataformas = $request->input('plataformas'); 
    // Array de libros 
    $videojuegos = [ 
    [
        'id' => 1,
        'nombre' => 'The Witcher 3: Wild Hunt',
        'plataforma' => 'PC',
        'precio' => 29.99
    ],
    [
        'id' => 2,
        'nombre' => 'God of War Ragnarök',
        'plataforma' => 'PlayStation',
        'precio' => 59.99
    ],
    [
        'id' => 3,
        'nombre' => 'Halo Infinite',
        'plataforma' => 'Xbox',
        'precio' => 39.99
    ],
    [
        'id' => 4,
        'nombre' => 'The Legend of Zelda: Tears of the Kingdom',
        'plataforma' => 'Nintendo Switch',
        'precio' => 59.99
    ],
    [
        'id' => 5,
        'nombre' => 'Cyberpunk 2077',
        'plataforma' => 'PC',
        'precio' => 34.99
    ],
    [
        'id' => 6,
        'nombre' => 'Spider-Man 2',
        'plataforma' => 'PlayStation',
        'precio' => 69.99
    ],
    [
        'id' => 7,
        'nombre' => 'Forza Horizon 5',
        'plataforma' => 'Xbox',
        'precio' => 49.99
    ],
    [
        'id' => 8,
        'nombre' => 'Mario Kart 8 Deluxe',
        'plataforma' => 'Nintendo Switch',
        'precio' => 44.99
    ],
    [
        'id' => 9,
        'nombre' => 'Minecraft',
        'plataforma' => 'PC',
        'precio' => 19.99
    ],
    [
        'id' => 10,
        'nombre' => 'The Last of Us Part II',
        'plataforma' => 'PlayStation',
        'precio' => 39.99
    ]
];
 
    // Filtramos los libros por categoría 
    $resultado = []; 
    foreach ($videojuegos as $videojuego) { 
        if (strtolower($videojuegos['plataformas']) == strtolower($plataformas)) { 
            $resultado[] = $videojuegos; 
        } 
    } 
    // Devolvemos los libros encontrados 
    return response()->json($resultado); 
    } 
   
}
