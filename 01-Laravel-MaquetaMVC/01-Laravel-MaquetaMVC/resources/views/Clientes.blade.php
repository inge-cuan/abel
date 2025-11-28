@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Clientes</h1>
            <p class="text-gray-500 mt-1">Administra la base de datos de clientes</p>
        </div>
        <button class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all">
            + Nuevo Cliente
        </button>
    </div>

    <!-- Tabla de Clientes -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nombre</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Email</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Teléfono</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Pedidos</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Gasto Total</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3 font-medium">Juan García</td>
                    <td class="px-6 py-3">juan@email.com</td>
                    <td class="px-6 py-3">+34 612345678</td>
                    <td class="px-6 py-3">5</td>
                    <td class="px-6 py-3">$3,245.50</td>
                    <td class="px-6 py-3"><button class="text-blue-600 hover:underline text-sm">Editar</button></td>
                </tr>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3 font-medium">María López</td>
                    <td class="px-6 py-3">maria@email.com</td>
                    <td class="px-6 py-3">+34 698765432</td>
                    <td class="px-6 py-3">8</td>
                    <td class="px-6 py-3">$5,678.00</td>
                    <td class="px-6 py-3"><button class="text-blue-600 hover:underline text-sm">Editar</button></td>
                </tr>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3 font-medium">Carlos Ruiz</td>
                    <td class="px-6 py-3">carlos@email.com</td>
                    <td class="px-6 py-3">+34 634123456</td>
                    <td class="px-6 py-3">3</td>
                    <td class="px-6 py-3">$1,289.99</td>
                    <td class="px-6 py-3"><button class="text-blue-600 hover:underline text-sm">Editar</button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
