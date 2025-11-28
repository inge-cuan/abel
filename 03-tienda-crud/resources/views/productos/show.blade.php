@extends('productos.layout')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h2>Detalle del Producto</h2>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <a class="btn btn-secondary mb-3" href="{{ route('productos.index') }}">Regresar</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>{{ $producto->nombre }}</h5>
    </div>
    <div class="card-body">
        <div class="row mb-2">
            <div class="col-md-3"><strong>ID:</strong></div>
            <div class="col-md-9">{{ $producto->id }}</div>
        </div>
        <div class="row mb-2">
            <div class="col-md-3"><strong>Nombre:</strong></div>
            <div class="col-md-9">{{ $producto->nombre }}</div>
        </div>
        <div class="row mb-2">
            <div class="col-md-3"><strong>Descripción:</strong></div>
            <div class="col-md-9">{{ $producto->descripcion }}</div>
        </div>
        <div class="row mb-2">
            <div class="col-md-3"><strong>Precio:</strong></div>
            <div class="col-md-9">${{ number_format($producto->precio, 2) }}</div>
        </div>
        <div class="row mb-2">
            <div class="col-md-3"><strong>Stock:</strong></div>
            <div class="col-md-9">{{ $producto->stock }}</div>
        </div>
        <div class="row mb-2">
            <div class="col-md-3"><strong>Categoría:</strong></div>
            <div class="col-md-9">{{ $producto->categoria }}</div>
        </div>
    </div>
</div>
@endsection