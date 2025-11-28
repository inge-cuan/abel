@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Productos</h1>
            <p class="text-gray-500 mt-1">Gestiona el catálogo de productos de tu tienda</p>
        </div>
        <button class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all">
            + Nuevo Producto
        </button>
    </div>

    <!-- Tabla de Productos -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nombre</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Categoría</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Precio</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Stock</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3">Laptop Dell</td>
                    <td class="px-6 py-3">Electrónica</td>
                    <td class="px-6 py-3">$899.99</td>
                    <td class="px-6 py-3"><span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">12</span></td>
                    <td class="px-6 py-3"><button class="text-blue-600 hover:underline text-sm">Editar</button></td>
                </tr>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3">Mouse Logitech</td>
                    <td class="px-6 py-3">Accesorios</td>
                    <td class="px-6 py-3">$29.99</td>
                    <td class="px-6 py-3"><span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">45</span></td>
                    <td class="px-6 py-3"><button class="text-blue-600 hover:underline text-sm">Editar</button></td>
                </tr>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3">Teclado Mecánico</td>
                    <td class="px-6 py-3">Accesorios</td>
                    <td class="px-6 py-3">$149.99</td>
                    <td class="px-6 py-3"><span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm">5</span></td>
                    <td class="px-6 py-3"><button class="text-blue-600 hover:underline text-sm">Editar</button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
