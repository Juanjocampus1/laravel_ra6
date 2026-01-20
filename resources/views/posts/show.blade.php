@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="mb-6">
    <a href="{{ route('posts.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
        ← Volver a publicaciones
    </a>
</div>

<!-- Artículo completo -->
<article class="bg-white rounded-lg shadow-lg overflow-hidden">
    <!-- Header del artículo -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white p-8">
        <div class="flex items-center space-x-3 mb-4">
            <span class="bg-white bg-opacity-20 text-white text-sm font-semibold px-4 py-1 rounded-full">
                {{ strtoupper($post->category) }}
            </span>
            @if($post->is_published)
                <span class="bg-green-500 text-white text-sm font-semibold px-4 py-1 rounded-full">
                    ✓ Publicado
                </span>
            @else
                <span class="bg-gray-500 text-white text-sm font-semibold px-4 py-1 rounded-full">
                    Borrador
                </span>
            @endif
        </div>
        <h1 class="text-4xl font-bold mb-4">{{ $post->title }}</h1>
        <p class="text-xl text-blue-100">{{ $post->excerpt }}</p>
    </div>

    <!-- Información del autor -->
    <div class="border-b p-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('users.show', $post->user) }}" class="flex items-center space-x-3 hover:opacity-75">
                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-xl">
                    {{ strtoupper(substr($post->user->name, 0, 1)) }}
                </div>
                <div>
                    <p class="font-semibold text-gray-800">{{ $post->user->name }}</p>
                    <p class="text-sm text-gray-500">@{{ $post->user->username }}</p>
                </div>
            </a>
            <div class="flex items-center space-x-6 text-sm text-gray-500">
                <span class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    <span class="font-semibold">{{ number_format($post->views) }}</span> vistas
                </span>
                @if($post->published_at)
                <span class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    {{ $post->published_at->format('d \d\e F \d\e Y') }}
                </span>
                @endif
            </div>
        </div>
    </div>

    <!-- Contenido del artículo -->
    <div class="p-8">
        <div class="prose prose-lg max-w-none">
            {!! nl2br(e($post->content)) !!}
        </div>
    </div>

    <!-- Footer del artículo -->
    <div class="bg-gray-50 p-6 border-t">
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-500">
                <p>Creado el {{ $post->created_at->format('d/m/Y H:i') }}</p>
                @if($post->updated_at != $post->created_at)
                <p>Actualizado el {{ $post->updated_at->format('d/m/Y H:i') }}</p>
                @endif
            </div>
            <a href="{{ route('users.show', $post->user) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition-colors">
                Ver más de {{ $post->user->name }}
            </a>
        </div>
    </div>
</article>

<!-- Más publicaciones del mismo autor -->
@php
    $otherPosts = $post->user->posts()->where('id', '!=', $post->id)->take(3)->get();
@endphp

@if($otherPosts->count() > 0)
<div class="mt-12">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Más de {{ $post->user->name }}</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($otherPosts as $otherPost)
        <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow p-4">
            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                {{ $otherPost->category }}
            </span>
            <h3 class="text-lg font-bold text-gray-800 mt-2 mb-2">{{ $otherPost->title }}</h3>
            <p class="text-sm text-gray-600 mb-3">{{ Str::limit($otherPost->excerpt, 100) }}</p>
            <a href="{{ route('posts.show', $otherPost) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                Leer más →
            </a>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection

