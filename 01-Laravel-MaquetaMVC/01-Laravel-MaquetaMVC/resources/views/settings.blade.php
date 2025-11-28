@extends('layouts.app')

@section('title', 'Settings')

@section('content')
    <div class="max-w-7xl mx-auto">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Settings</h1>
        <p class="text-lg text-gray-600 mb-6">Configuraciones del sistema.</p>

        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Preferencias</h2>

            <div class="space-y-4">
                <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                    <div>
                        <h3 class="font-semibold text-gray-800">Notificaciones</h3>
                        <p class="text-sm text-gray-500">Recibe alertas por email</p>
                    </div>
                    <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        Activar
                    </button>
                </div>

                <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                    <div>
                        <h3 class="font-semibold text-gray-800">Modo Oscuro</h3>
                        <p class="text-sm text-gray-500">Cambiar tema de la aplicación</p>
                    </div>
                    <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                        Desactivado
                    </button>
                </div>

                <div class="flex items-center justify-between pb-4">
                    <div>
                        <h3 class="font-semibold text-gray-800">Idioma</h3>
                        <p class="text-sm text-gray-500">Español (México)</p>
                    </div>
                    <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                        Cambiar
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection