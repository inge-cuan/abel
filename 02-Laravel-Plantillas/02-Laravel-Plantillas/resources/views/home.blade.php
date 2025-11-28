@extends('layouts.app')

@section('title', 'MotoHub - Plantillas de Ejemplo')

@section('content')
<!-- INTRODUCCIÓN MINIMALISTA -->
<div class="mb-12">
  <h2 class="text-4xl font-bold mb-3">Bienvenido a MotoHub</h2>
  <p class="text-gray-600 text-lg">Plantillas de ejemplo para mostrar diferentes tipos de motos.</p>
</div>

<!-- GRID DE PLANTILLAS -->
<div class="grid md:grid-cols-3 gap-6">

  <!-- PLANTILLA 1: MOTO DEPORTIVA -->
  <div class="bg-white rounded-lg shadow hover:shadow-lg transition p-6 border-l-4 border-orange-600">
    <h3 class="text-2xl font-bold mb-2">🏍️ Moto Deportiva</h3>
    <div class="bg-red-100 h-32 rounded mb-4 flex items-center justify-center text-5xl">🏍️</div>
    <div class="space-y-2 text-sm">
      <p><strong>Modelo:</strong> Yamaha YZF-R1</p>
      <p><strong>Potencia:</strong> 200 HP</p>
      <p><strong>Velocidad:</strong> 299 km/h</p>
      <p><strong>0-100:</strong> 2.7 segundos</p>
    </div>
    <button class="mt-4 w-full bg-orange-600 text-white py-2 rounded hover:bg-orange-700 transition">Ver Detalles</button>
  </div>

  <!-- PLANTILLA 2: MOTO CRUISER -->
  <div class="bg-white rounded-lg shadow hover:shadow-lg transition p-6 border-l-4 border-yellow-600">
    <h3 class="text-2xl font-bold mb-2">👑 Moto Cruiser</h3>
    <div class="bg-yellow-100 h-32 rounded mb-4 flex items-center justify-center text-5xl">🏍️</div>
    <div class="space-y-2 text-sm">
      <p><strong>Modelo:</strong> Harley-Davidson Road King</p>
      <p><strong>Potencia:</strong> 117 HP</p>
      <p><strong>Velocidad:</strong> 180 km/h</p>
      <p><strong>Cilindrada:</strong> 1746 cc</p>
    </div>
    <button class="mt-4 w-full bg-orange-600 text-white py-2 rounded hover:bg-orange-700 transition">Ver Detalles</button>
  </div>

  <!-- PLANTILLA 3: MOTO ADVENTURE -->
  <div class="bg-white rounded-lg shadow hover:shadow-lg transition p-6 border-l-4 border-green-600">
    <h3 class="text-2xl font-bold mb-2">🏔️ Moto Adventure</h3>
    <div class="bg-green-100 h-32 rounded mb-4 flex items-center justify-center text-5xl">🏍️</div>
    <div class="space-y-2 text-sm">
      <p><strong>Modelo:</strong> BMW R 1250 GS</p>
      <p><strong>Potencia:</strong> 136 HP</p>
      <p><strong>Velocidad:</strong> 220 km/h</p>
      <p><strong>Cilindrada:</strong> 1254 cc</p>
    </div>
    <button class="mt-4 w-full bg-orange-600 text-white py-2 rounded hover:bg-orange-700 transition">Ver Detalles</button>
  </div>

</div>

@endsection

@section('footer', '© 2025 MotoHub - Plantillas Minimalistas')