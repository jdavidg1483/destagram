<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Comentario;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{
    public function store(Request $request, User $user, Post $post)
    {
        // Validar
        $request->validate([
            'comentario' => 'required|max:255',
        ]);

        // Guardar comentario
        Comentario::create([
            'user_id'   => auth()->id(),
            'post_id'   => $post->id,
            'comentario'=> $request->comentario
        ]);

        // Mensaje flash
        return back()->with('mensaje', 'Comentario guardado con éxito');
    }
}
