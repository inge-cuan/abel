<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'MotoHub')</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800">
  <!-- HEADER -->
  <header class="bg-white shadow-sm">
    <div class="max-w-6xl mx-auto px-6 py-4">
      <h1 class="text-3xl font-bold text-orange-600">🏍️ MotoHub</h1>
    </div>
  </header>

  <!-- MAIN CONTENT -->
  <main class="max-w-6xl mx-auto px-6 py-8">
    @yield('content')
  </main>

  <!-- FOOTER -->
  <footer class="bg-gray-100 border-t mt-8">
    <div class="max-w-6xl mx-auto px-6 py-6 text-center text-gray-600 text-sm">
      <p>@yield('footer', '© 2025 MotoHub')</p>
    </div>
  </footer>
</body>

</html>