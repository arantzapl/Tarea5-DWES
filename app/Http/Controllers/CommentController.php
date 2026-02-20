<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller {
    
    public function store(Request $request, Post $post) {
        $validated = $request->validate([
            'autor' => 'required|string|max:255',
            'contenido' => 'required|string|min:5',
        ]);

        $post->comments()->create($validated);

        return redirect()->route('posts.show', $post)->with('success', 'Comentario agregado correctamente');
    }

}
