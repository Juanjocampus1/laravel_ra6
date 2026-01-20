@extends('layouts.app')

@section('title', 'Publicaciones')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">📝 Todas las Publicaciones</h2>
    <p class="text-gray-600 mt-2">Total de publicaciones: <span class="font-bold text-blue-600">{{ $posts->total() }}</span></p>
</div>

<div class="space-y-6">
    @foreach($posts as $post)
    <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 p-6">
        <div class="flex justify-between items-start mb-4">
            <div class="flex-1">
                <div class="flex items-center space-x-3 mb-2">
                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full">
                        {{ strtoupper($post->category) }}
                    </span>
                    @if($post->is_published)
                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded-full">
                            ✓ Publicado
                        </span>
                    @else
                        <span class="bg-gray-100 text-gray-800 text-xs font-semibold px-3 py-1 rounded-full">
                            Borrador
                        </span>
                    @endif
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ $post->title }}</h3>
                <p class="text-gray-600 mb-3">{{ $post->excerpt }}</p>
            </div>
        </div>

        <div class="border-t pt-4 mt-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('users.show', $post->user) }}" class="flex items-center space-x-2 hover:text-blue-600">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-sm">
                            {{ strtoupper(substr($post->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">{{ $post->user->name }}</p>
                            <p class="text-xs text-gray-500">@{{ $post->user->username }}</p>
                        </div>
                    </a>
                    <div class="flex items-center space-x-3 text-sm text-gray-500">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            {{ number_format($post->views) }}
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
                </div>
                <a href="{{ route('posts.show', $post) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition-colors duration-200">
                    Leer más
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Paginación -->
<div class="mt-8">
    {{ $posts->links() }}
</div>

@if($posts->isEmpty())
<div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mt-6" role="alert">
    <p class="font-bold">No hay publicaciones</p>
    <p>Ejecuta <code class="bg-yellow-200 px-2 py-1 rounded">php artisan db:seed</code> para generar datos de prueba.</p>
</div>
@endif
@endsection

