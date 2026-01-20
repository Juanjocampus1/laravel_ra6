<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Muestra la lista de todas las publicaciones
     */
    public function index()
    {
        $posts = Post::with('user')->latest('published_at')->paginate(10);
        return view('posts.index', compact('posts'));
    }

    /**
     * Muestra una publicación específica
     */
    public function show(Post $post)
    {
        $post->load('user');
        return view('posts.show', compact('post'));
    }
}

