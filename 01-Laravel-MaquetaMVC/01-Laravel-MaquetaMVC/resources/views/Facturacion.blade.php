@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Facturación</h1>
            <p class="text-gray-500 mt-1">Genera y gestiona facturas de tus ventas</p>
        </div>
        <button class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all">
            + Nueva Factura
        </button>
    </div>

    <!-- Tabla de Facturas -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">#Factura</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Cliente</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Fecha</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Subtotal</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">IVA</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Total</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Estado</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3">#FAC-001</td>
                    <td class="px-6 py-3">Juan García</td>
                    <td class="px-6 py-3">21/11/2025</td>
                    <td class="px-6 py-3">$1,000.00</td>
                    <td class="px-6 py-3">$210.00</td>
                    <td class="px-6 py-3">$1,210.00</td>
                    <td class="px-6 py-3"><span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">Pagada</span></td>
                    <td class="px-6 py-3"><button class="text-blue-600 hover:underline text-sm">Descargar</button></td>
                </tr>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3">#FAC-002</td>
                    <td class="px-6 py-3">María López</td>
                    <td class="px-6 py-3">20/11/2025</td>
                    <td class="px-6 py-3">$500.00</td>
                    <td class="px-6 py-3">$105.00</td>
                    <td class="px-6 py-3">$605.00</td>
                    <td class="px-6 py-3"><span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">Pagada</span></td>
                    <td class="px-6 py-3"><button class="text-blue-600 hover:underline text-sm">Descargar</button></td>
                </tr>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-3">#FAC-003</td>
                    <td class="px-6 py-3">Carlos Ruiz</td>
                    <td class="px-6 py-3">19/11/2025</td>
                    <td class="px-6 py-3">$750.00</td>
                    <td class="px-6 py-3">$157.50</td>
                    <td class="px-6 py-3">$907.50</td>
                    <td class="px-6 py-3"><span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm">Pendiente</span></td>
                    <td class="px-6 py-3"><button class="text-blue-600 hover:underline text-sm">Descargar</button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
