<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\ArtistController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function (Request $request) {
    Log::info("Meu dado");
    return "Hello World";
});

Route::get('/ola', function () {
    $logado = true;
    $nome = "Amanda";
    
    return view('ola', [
        'logado' => $logado, 
        'nome' => $nome
    ]);
});

Route::get('/lista', function () {
    $lista = ['Agbê', 'Caixa', 'Goguê', 'Alfaia'];
    return view('lista', compact('lista'));
});

Route::get('/albums/create', [AlbumController::class, 'create'])->name('albums.create');
Route::post('/albums', [AlbumController::class, 'store'])->name('albums.store');
Route::get('/albums', [AlbumController::class, 'index'])->name('albums.index');
Route::get('/artists/create', [ArtistController::class, 'create'])->name('artists.create');
Route::post('/artists', [ArtistController::class, 'store'])->name('artists.store');