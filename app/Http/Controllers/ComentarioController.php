<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComentarioController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'conteudo' => 'required|string',
            'post_id' => 'required|exists:posts,id',
        ]);

        Comentario::create([
            'conteudo' => $request->conteudo,
            'post_id' => $request->post_id,
            'user_id' => Auth::id(),
        ]);

        return back();
    }

    public function destroy(Comentario $comentario)
    {
        if ($comentario->user_id !== Auth::id()) {
            abort(403, 'Ação não autorizada.');
        }

        $comentario->delete();

        return back();
    }
}