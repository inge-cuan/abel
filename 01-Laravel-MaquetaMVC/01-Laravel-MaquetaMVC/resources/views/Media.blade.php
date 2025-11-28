@extends('layouts.app')

@section('title', 'Media')

@section('content')
    <div class="max-w-7xl mx-auto">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Media</h1>
        <p class="text-lg text-gray-600 mb-6">Galería de archivos multimedia.</p>

        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Galería</h2>

            <!-- Grid de imágenes -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <div
                    class="aspect-square bg-gray-200 rounded-lg flex items-center justify-center hover:shadow-lg transition-shadow cursor-pointer">
                    <i class="fas fa-image text-gray-400 text-4xl"></i>
                </div>
                <div
                    class="aspect-square bg-gray-200 rounded-lg flex items-center justify-center hover:shadow-lg transition-shadow cursor-pointer">
                    <i class="fas fa-video text-gray-400 text-4xl"></i>
                </div>
                <div
                    class="aspect-square bg-gray-200 rounded-lg flex items-center justify-center hover:shadow-lg transition-shadow cursor-pointer">
                    <i class="fas fa-file-pdf text-gray-400 text-4xl"></i>
                </div>
                <div
                    class="aspect-square bg-gray-200 rounded-lg flex items-center justify-center hover:shadow-lg transition-shadow cursor-pointer">
                    <i class="fas fa-file-audio text-gray-400 text-4xl"></i>
                </div>
            </div>
        </div>
    </div>
@endsection