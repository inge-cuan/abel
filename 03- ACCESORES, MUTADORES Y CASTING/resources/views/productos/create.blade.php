@extends('productos.layout')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h2>Crear Nuevo Producto</h2>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <a class="btn btn-secondary mb-3" href="{{ route('productos.index') }}">Regresar</a>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>¡Ups!</strong> Hay algunos problemas con los datos ingresados.<br><br>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('productos.store') }}" method="POST">
    @csrf
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nombre" class="form-label">Nombre:</label>
            <input type="text" name="nombre" class="form-control" placeholder="Nombre del producto" 
                   value="{{ old('nombre') }}">
        </div>
        
        <div class="col-md-6 mb-3">
            <label for="categoria" class="form-label">Categoría:</label>
            <input type="text" name="categoria" class="form-control" placeholder="Categoría" 
                   value="{{ old('categoria') }}">
        </div>
        
        <div class="col-md-12 mb-3">
            <label for="descripcion" class="form-label">Descripción:</label>
            <textarea class="form-control" name="descripcion" placeholder="Descripción del producto" 
                      rows="3">{{ old('descripcion') }}</textarea>
        </div>
        
        <div class="col-md-6 mb-3">
            <label for="precio" class="form-label">Precio:</label>
            <input type="number" name="precio" class="form-control" placeholder="0.00" 
                   step="0.01" value="{{ old('precio') }}">
        </div>
        
        <div class="col-md-6 mb-3">
            <label for="stock" class="form-label">Stock:</label>
            <input type="number" name="stock" class="form-control" placeholder="0" 
                   value="{{ old('stock') }}">
        </div>
        
        <div class="col-md-12">
            <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
    </div>
</form>
@endsection