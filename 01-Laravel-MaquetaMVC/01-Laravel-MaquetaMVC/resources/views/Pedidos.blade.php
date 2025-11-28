@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Pedidos</h1>
            <p class="text-gray-500 mt-1">Consulta y gestiona todos los pedidos de tus clientes</p>
        </div>
    </div>

    <!-- Tabla de Pedidos -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">#Pedido</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Cliente</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Fecha</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Total</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Estado</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3">#ORD001</td>
                    <td class="px-6 py-3">Juan García</td>
                    <td class="px-6 py-3">21/11/2025</td>
                    <td class="px-6 py-3">$1,245.50</td>
                    <td class="px-6 py-3"><span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">Enviado</span></td>
                    <td class="px-6 py-3"><button class="text-blue-600 hover:underline text-sm">Ver</button></td>
                </tr>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3">#ORD002</td>
                    <td class="px-6 py-3">María López</td>
                    <td class="px-6 py-3">20/11/2025</td>
                    <td class="px-6 py-3">$567.00</td>
                    <td class="px-6 py-3"><span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">Entregado</span></td>
                    <td class="px-6 py-3"><button class="text-blue-600 hover:underline text-sm">Ver</button></td>
                </tr>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3">#ORD003</td>
                    <td class="px-6 py-3">Carlos Ruiz</td>
                    <td class="px-6 py-3">19/11/2025</td>
                    <td class="px-6 py-3">$789.99</td>
                    <td class="px-6 py-3"><span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm">Pendiente</span></td>
                    <td class="px-6 py-3"><button class="text-blue-600 hover:underline text-sm">Ver</button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
