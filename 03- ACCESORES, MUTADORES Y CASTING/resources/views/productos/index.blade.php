@extends('productos.layout')

@section('content')
<div class="row mb-4">
    <div class="col-lg-12">
        <h2>Lista de Productos</h2>
    </div>
</div>

<div class="row mb-3">
    <div class="col-lg-12">
        <a class="btn btn-success" href="{{ route('productos.create') }}">
            Crear Nuevo Producto
        </a>
    </div>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Categoría</th>
            <th width="280px">Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($productos as $producto)
        <tr>
            <td>{{ $producto->id }}</td>
            <td>{{ $producto->nombre }}</td>
            <td>{{ Str::limit($producto->descripcion, 50) }}</td>
            <td>${{ number_format($producto->precio, 2) }}</td>
            <td>{{ $producto->stock }}</td>
            <td>{{ $producto->categoria }}</td>
            <td>
                <form action="{{ route('productos.destroy', $producto->id) }}" method="POST">
                    <a class="btn btn-info btn-sm" href="{{ route('productos.show', $producto->id) }}">
                        Ver
                    </a>
                    <a class="btn btn-primary btn-sm" href="{{ route('productos.edit', $producto->id) }}">
                        Editar
                    </a>
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" 
                            onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                        Eliminar
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">No hay productos registrados</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection