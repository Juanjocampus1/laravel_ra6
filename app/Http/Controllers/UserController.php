<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Muestra la lista de todos los usuarios
     */
    public function index()
    {
        $users = User::withCount('posts')->latest()->get();
        return view('users.index', compact('users'));
    }

    /**
     * Muestra un usuario específico con sus publicaciones
     */
    public function show(User $user)
    {
        $user->load('posts');
        return view('users.show', compact('user'));
    }
}

