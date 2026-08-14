<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    public function create()
    {
        return view('artists.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Artist::create($request->all());

        return redirect()->route('albums.create')->with('success', 'Artista cadastrado! Agr cadastre um álbum pra ele.');
    }
}