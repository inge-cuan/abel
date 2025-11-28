@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Inventario</h1>
            <p class="text-gray-500 mt-1">Control de stock y disponibilidad de productos</p>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <p class="text-gray-500 text-sm">Total de Productos</p>
            <p class="text-3xl font-bold text-gray-900">127</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <p class="text-gray-500 text-sm">Stock Bajo</p>
            <p class="text-3xl font-bold text-yellow-600">12</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <p class="text-gray-500 text-sm">Agotados</p>
            <p class="text-3xl font-bold text-red-600">3</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <p class="text-gray-500 text-sm">Valor Total</p>
            <p class="text-3xl font-bold text-green-600">$45,230</p>
        </div>
    </div>

    <!-- Tabla de Inventario -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Producto</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">SKU</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Stock Actual</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Mínimo</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Estado</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3">Laptop Dell</td>
                    <td class="px-6 py-3">SKU-001</td>
                    <td class="px-6 py-3">12</td>
                    <td class="px-6 py-3">10</td>
                    <td class="px-6 py-3"><span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">Normal</span></td>
                    <td class="px-6 py-3"><button class="text-blue-600 hover:underline text-sm">Actualizar</button></td>
                </tr>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3">Mouse Logitech</td>
                    <td class="px-6 py-3">SKU-002</td>
                    <td class="px-6 py-3">5</td>
                    <td class="px-6 py-3">15</td>
                    <td class="px-6 py-3"><span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm">Bajo</span></td>
                    <td class="px-6 py-3"><button class="text-blue-600 hover:underline text-sm">Actualizar</button></td>
                </tr>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3">Teclado Mecánico</td>
                    <td class="px-6 py-3">SKU-003</td>
                    <td class="px-6 py-3">0</td>
                    <td class="px-6 py-3">10</td>
                    <td class="px-6 py-3"><span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm">Agotado</span></td>
                    <td class="px-6 py-3"><button class="text-blue-600 hover:underline text-sm">Actualizar</button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
