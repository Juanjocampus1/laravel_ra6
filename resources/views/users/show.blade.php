@extends('layouts.app')

@section('title', 'Detalles de ' . $user->name)

@section('content')
<div class="mb-6">
    <a href="{{ route('users.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
        ← Volver a la lista
    </a>
</div>

<!-- Tarjeta de usuario -->
<div class="bg-white rounded-lg shadow-lg p-8 mb-8">
    <div class="flex items-start justify-between mb-6">
        <div class="flex items-center space-x-4">
            <div class="w-20 h-20 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-3xl">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ $user->name }}</h1>
                <p class="text-lg text-gray-600">@{{ $user->username }}</p>
            </div>
        </div>
        @if($user->role === 'admin')
            <span class="bg-red-500 text-white px-4 py-2 rounded-full font-semibold">ADMIN</span>
        @else
            <span class="bg-green-500 text-white px-4 py-2 rounded-full font-semibold">USER</span>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-3">
            <div class="flex items-center text-gray-700">
                <svg class="w-5 h-5 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <span class="font-semibold mr-2">Email:</span> {{ $user->email }}
            </div>
            <div class="flex items-center text-gray-700">
                <svg class="w-5 h-5 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span class="font-semibold mr-2">Rol:</span> {{ ucfirst($user->role) }}
            </div>
            <div class="flex items-center text-gray-700">
                <svg class="w-5 h-5 mr-3 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="font-semibold mr-2">Estado:</span>
                @if($user->active)
                    <span class="text-green-600 font-semibold">Activo</span>
                @else
                    <span class="text-red-600 font-semibold">Inactivo</span>
                @endif
            </div>
        </div>
        <div class="space-y-3">
            <div class="flex items-center text-gray-700">
                <svg class="w-5 h-5 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span class="font-semibold mr-2">Publicaciones:</span> {{ $user->posts->count() }}
            </div>
            <div class="flex items-center text-gray-700">
                <svg class="w-5 h-5 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span class="font-semibold mr-2">Registrado:</span> {{ $user->created_at->format('d/m/Y H:i') }}
            </div>
            @if($user->email_verified_at)
            <div class="flex items-center text-gray-700">
                <svg class="w-5 h-5 mr-3 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="font-semibold mr-2">Email verificado:</span> Sí
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Publicaciones del usuario -->
<div class="bg-white rounded-lg shadow-lg p-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">📝 Publicaciones de {{ $user->name }}</h2>

    @if($user->posts->count() > 0)
        <div class="space-y-6">
            @foreach($user->posts as $post)
            <div class="border-l-4 border-blue-500 pl-4 hover:bg-gray-50 p-4 rounded transition-colors">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-xl font-semibold text-gray-800">{{ $post->title }}</h3>
                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                        {{ $post->category }}
                    </span>
                </div>
                <p class="text-gray-600 mb-3">{{ $post->excerpt }}</p>
                <div class="flex items-center justify-between text-sm text-gray-500">
                    <div class="flex items-center space-x-4">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            {{ number_format($post->views) }} vistas
                        </span>
                        @if($post->published_at)
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            {{ $post->published_at->format('d/m/Y') }}
                        </span>
                        @endif
                    </div>
                    <a href="{{ route('posts.show', $post) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                        Leer más →
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-500 text-center py-8">Este usuario no tiene publicaciones aún.</p>
    @endif
</div>
@endsection

