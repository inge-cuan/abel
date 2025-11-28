@extends('layouts.app')

@section('title', 'Posts')

@section('content')
    <div class="max-w-7xl mx-auto">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Posts</h1>
        <p class="text-lg text-gray-600 mb-6">Lista de todas tus publicaciones.</p>

        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Publicaciones Recientes</h2>

            <!-- Lista de posts -->
            <div class="space-y-4">
                <div class="border-b border-gray-200 pb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Mi primer post</h3>
                    <p class="text-sm text-gray-500 mt-1">Publicado el 1 de noviembre, 2025</p>
                    <p class="text-gray-600 mt-2">Este es un resumen del primer post...</p>
                </div>

                <div class="border-b border-gray-200 pb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Segundo artículo</h3>
                    <p class="text-sm text-gray-500 mt-1">Publicado el 3 de noviembre, 2025</p>
                    <p class="text-gray-600 mt-2">Contenido del segundo artículo...</p>
                </div>

                <div class="pb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Último post</h3>
                    <p class="text-sm text-gray-500 mt-1">Publicado el 5 de noviembre, 2025</p>
                    <p class="text-gray-600 mt-2">Información del último post publicado...</p>
                </div>
            </div>
        </div>
    </div>
@endsection