<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 flex flex-col min-h-screen">

    {{-- Header --}}
    <header class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
        <div class="max-w-6xl mx-auto px-4 py-8">
            <h1 class="text-4xl font-bold text-blue-600">🎨 Componentes Laravel</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2 text-lg">Biblioteca completa de componentes reutilizables</p>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-12">

        <h1 class="mb-8 font-bold text-3xl text-gray-800 dark:text-white">Galería de Componentes</h1>
        <p class="text-gray-600 dark:text-gray-300 mb-12 text-lg">Explora todos los componentes reutilizables disponibles en esta aplicación.</p>

        {{-- SECCIÓN 1: Botones --}}
        <x-section title="Botones" subtitle="Diferentes estilos y tamaños de botones interactivos">
            <div class="space-y-6">
                <div>
                    <h3 class="font-semibold text-gray-700 dark:text-gray-200 mb-3">Tipos de botones:</h3>
                    <div class="flex flex-wrap gap-3">
                        <x-button type="primary" size="md" text="Primario" />
                        <x-button type="secondary" size="md" text="Secundario" />
                        <x-button type="success" size="md" text="Éxito" />
                        <x-button type="danger" size="md" text="Peligro" />
                        <x-button type="warning" size="md" text="Advertencia" />
                        <x-button type="outline" size="md" text="Outline" />
                    </div>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-700 dark:text-gray-200 mb-3">Tamaños:</h3>
                    <div class="flex flex-wrap gap-3">
                        <x-button type="primary" size="sm" text="Pequeño" />
                        <x-button type="primary" size="md" text="Medio" />
                        <x-button type="primary" size="lg" text="Grande" />
                    </div>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-700 dark:text-gray-200 mb-3">Estados:</h3>
                    <div class="flex flex-wrap gap-3">
                        <x-button type="primary" size="md" text="Habilitado" />
                        <x-button type="primary" size="md" text="Deshabilitado" disabled />
                    </div>
                </div>
            </div>
        </x-section>

        {{-- SECCIÓN 2: Badges --}}
        <x-section title="Badges (Etiquetas)" subtitle="Etiquetas de colores para categorizar información">
            <div class="space-y-6">
                <div>
                    <h3 class="font-semibold text-gray-700 dark:text-gray-200 mb-3">Colores disponibles:</h3>
                    <div class="flex flex-wrap gap-3">
                        <x-badge text="Azul" color="blue" />
                        <x-badge text="Rojo" color="red" />
                        <x-badge text="Verde" color="green" />
                        <x-badge text="Amarillo" color="yellow" />
                        <x-badge text="Púrpura" color="purple" />
                        <x-badge text="Rosa" color="pink" />
                    </div>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-700 dark:text-gray-200 mb-3">Tamaños:</h3>
                    <div class="flex flex-wrap gap-3 items-center">
                        <x-badge text="Pequeño" color="blue" size="sm" />
                        <x-badge text="Medio" color="blue" size="md" />
                        <x-badge text="Grande" color="blue" size="lg" />
                    </div>
                </div>
            </div>
        </x-section>

        {{-- SECCIÓN 3: Tarjetas de Estadísticas --}}
        <x-section title="Tarjetas de Estadísticas" subtitle="Mostrar datos importantes de forma visual">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <x-stat-card title="Usuarios" value="1,234" icon="👥" color="blue" />
                <x-stat-card title="Proyectos" value="42" icon="📁" color="green" />
                <x-stat-card title="Tareas" value="156" icon="✅" color="purple" />
                <x-stat-card title="Ingresos" value="$12.5K" icon="💰" color="red" />
            </div>
        </x-section>

        {{-- SECCIÓN 4: Tarjetas de contenido --}}
        <x-section title="Tarjetas de Contenido" subtitle="Componentes para mostrar contenido multimedia">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <x-card title="Laravel Framework"
                    description="El framework PHP más popular para desarrollo web moderno con sintaxis elegante y potente."
                    image="https://keepcoding.io/wp-content/uploads/2024/10/que-es-Laravel.jpg"
                    buttonText="Aprender más">
                    <div class="flex flex-wrap gap-2">
                        <x-badge text="#PHP" color="red" size="sm" />
                        <x-badge text="#Laravel" color="blue" size="sm" />
                    </div>
                </x-card>

                <x-card title="Tailwind CSS"
                    description="Framework CSS de utilidades que permite crear diseños modernos sin salir de tu HTML."
                    image="https://keepcoding.io/wp-content/uploads/2023/11/sidebar-web.jpg"
                    buttonText="Descubre más">
                    <div class="flex flex-wrap gap-2">
                        <x-badge text="#CSS" color="purple" size="sm" />
                        <x-badge text="#Utilidades" color="yellow" size="sm" />
                    </div>
                </x-card>
            </div>
        </x-section>

        {{-- SECCIÓN 5: Alertas --}}
        <x-section title="Alertas" subtitle="Notificaciones y mensajes para el usuario">
            <div class="space-y-3">
                <x-alert type="success" message="¡Operación exitosa!">
                    Tu cambio ha sido guardado correctamente en la base de datos.
                </x-alert>

                <x-alert type="danger" message="Error detectado">
                    Por favor revisa los campos requeridos antes de continuar.
                </x-alert>

                <x-alert type="info" message="Información importante">
                    Este es un mensaje informativo que requiere tu atención.
                </x-alert>
            </div>
        </x-section>

        {{-- SECCIÓN 6: Tarjetas de Usuario --}}
        <x-section title="Tarjetas de Usuario" subtitle="Mostrar información de perfiles y contactos">
            <div class="space-y-3">
                <x-user-card name="Alejandro Jiménez" email="alejandro.jimenez@ejemplo.com" phone="+34 912 345 678" />
                <x-user-card name="Sofía Hernández" email="sofia.hernandez@ejemplo.com" phone="+34 934 567 890" />
                <x-user-card name="Diego Fernández" email="diego.fernandez@ejemplo.com" phone="+34 954 678 901" />
                <x-user-card name="Valentina López" email="valentina.lopez@ejemplo.com" phone="+34 941 789 012" />
            </div>
        </x-section>

    </main>

    {{-- Footer --}}
    <footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 mt-16">
        <div class="max-w-6xl mx-auto px-4 py-8">
            <p class="text-gray-600 dark:text-gray-400 text-center">
                Hecho con ❤️ usando Laravel y Tailwind CSS
            </p>
        </div>
    </footer>

</body>

</html>
