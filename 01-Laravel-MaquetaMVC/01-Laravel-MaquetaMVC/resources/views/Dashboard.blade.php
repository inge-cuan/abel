@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="max-w-7xl mx-auto">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Dashboard</h1>
        <p class="text-lg text-gray-600 mb-6">Panel de control principal.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Card 1 -->
            <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-semibold text-gray-800">Posts</h3>
                    <i class="fas fa-file-alt text-blue-600 text-2xl"></i>
                </div>
                <p class="text-3xl font-bold text-gray-900">24</p>
                <p class="text-sm text-gray-500">Total de publicaciones</p>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-semibold text-gray-800">Media</h3>
                    <i class="fas fa-photo-video text-green-600 text-2xl"></i>
                </div>
                <p class="text-3xl font-bold text-gray-900">156</p>
                <p class="text-sm text-gray-500">Archivos multimedia</p>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-semibold text-gray-800">Pages</h3>
                    <i class="fas fa-book text-purple-600 text-2xl"></i>
                </div>
                <p class="text-3xl font-bold text-gray-900">8</p>
                <p class="text-sm text-gray-500">Páginas creadas</p>
            </div>
        </div>
    </div>
@endsection