<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', config('app.name', 'pagina cuan'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="bg-[#c7c797] text-[#1b1b18] min-h-screen flex flex-col">
    <!-- Navbar Superior con Imagen -->
    <header class="w-full bg-white border-b border-gray-200 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 h-32 flex items-center justify-between">
            <img src="{{ asset('imagen.jpg') }}" alt="Logo" class="h-28 rounded-lg object-contain">
        </div>
    </header>

    <!-- Contenido Principal -->
    <div class="flex flex-1 w-full">
        <main class="flex flex-col lg:flex-row w-full">
            <!-- Sidebar con Menú -->
            <aside class="w-full lg:w-72 bg-gray-100 border-r border-gray-300 p-6 shadow-sm">
                <div class="space-y-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 mb-2">🏪 Tienda Online</h1>
                        <p class="text-sm text-gray-500">
                            Gestiona tu negocio
                        </p>
                    </div>

                    <nav class="space-y-2">
                        <a href="{{ route('dashboard') }}"
                            class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-blue-600 hover:text-white' }} rounded-xl transition-all duration-200 shadow-sm hover:shadow-md group">
                            <i class="fas fa-tachometer-alt w-5 text-center"></i>
                            <span class="font-medium">Dashboard</span>
                        </a>

                        <a href="{{ route('productos') }}"
                            class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('productos') ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-blue-600 hover:text-white' }} rounded-xl transition-all duration-200 shadow-sm hover:shadow-md group">
                            <i class="fas fa-box w-5 text-center group-hover:scale-110 transition-transform"></i>
                            <span class="font-medium">Productos</span>
                        </a>

                        <a href="{{ route('pedidos') }}"
                            class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('pedidos') ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-blue-600 hover:text-white' }} rounded-xl transition-all duration-200 shadow-sm hover:shadow-md group">
                            <i class="fas fa-shopping-cart w-5 text-center group-hover:scale-110 transition-transform"></i>
                            <span class="font-medium">Pedidos</span>
                        </a>

                        <a href="{{ route('clientes') }}"
                            class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('clientes') ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-blue-600 hover:text-white' }} rounded-xl transition-all duration-200 shadow-sm hover:shadow-md group">
                            <i class="fas fa-users w-5 text-center group-hover:scale-110 transition-transform"></i>
                            <span class="font-medium">Clientes</span>
                        </a>

                        <a href="{{ route('inventario') }}"
                            class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('inventario') ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-blue-600 hover:text-white' }} rounded-xl transition-all duration-200 shadow-sm hover:shadow-md group">
                            <i class="fas fa-warehouse w-5 text-center group-hover:scale-110 transition-transform"></i>
                            <span class="font-medium">Inventario</span>
                        </a>

                        <a href="{{ route('facturacion') }}"
                            class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('facturacion') ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-blue-600 hover:text-white' }} rounded-xl transition-all duration-200 shadow-sm hover:shadow-md group">
                            <i class="fas fa-receipt w-5 text-center group-hover:scale-110 transition-transform"></i>
                            <span class="font-medium">Facturación</span>
                        </a>
                    </nav>
                </div>
            </aside>

            <!-- Área de Contenido Dinámico -->
            <div class="flex-1 p-8">
                @yield('content')
            </div>
        </main>
    </div>
</body>

</html>