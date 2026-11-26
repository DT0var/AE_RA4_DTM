<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\VideojuegosControlerDTM;

Route::prefix('videojuegos')->name('videojuegos.')->group(function(){
    route::get('/', [VideojuegosControlerDTM::class, 'index']) -> name('index');

    route::get('/{id}', [VideojuegosControlerDTM::class, 'show']) -> name('show');

    route::get('/plataformas', [VideojuegosControlerDTM::class, 'plataformas']) -> name('plataformas');
});
