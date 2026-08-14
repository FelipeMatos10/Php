<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Album; 
use App\Http\Requests\StoreAlbumRequest;

class AlbumController extends Controller
{
    public function create()
        {
            $artists = \App\Models\Artist::all();
            return view('albums.create', compact('artists'));
        }

    public function store(StoreAlbumRequest $request)
    {
        Album::create($request->validated());

        return redirect()->route('albums.index')->with('success', 'Álbum salvo com sucesso!');
    }
    public function index()
    {
        return "Deu bom! Álbum salvo e validado com sucesso.";
    }
}