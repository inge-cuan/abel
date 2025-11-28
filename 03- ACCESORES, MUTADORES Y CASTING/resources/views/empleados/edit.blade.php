@extends('empleados.layout')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h2><i class="bi bi-pencil-square"></i> Editar Empleado</h2>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <a class="btn btn-secondary mb-3" href="{{ route('empleados.index') }}">
            <i class="bi bi-arrow-left"></i> Regresar
        </a>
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

<div class="card">
    <div class="card-body">
        <form action="{{ route('empleados.update', $empleado->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nombre" class="form-label">Nombre: <span class="text-danger">*</span></label>
                    <input type="text" name="nombre" value="{{ $empleado->nombre }}" 
                           class="form-control" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="apellido" class="form-label">Apellido: <span class="text-danger">*</span></label>
                    <input type="text" name="apellido" value="{{ $empleado->apellido }}" 
                           class="form-control" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email: <span class="text-danger">*</span></label>
                    <input type="email" name="email" value="{{ $empleado->email }}" 
                           class="form-control" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">Nueva Contraseña:</label>
                    <input type="password" name="password" class="form-control" 
                           placeholder="Dejar en blanco para no cambiar">
                    <small class="text-muted">Solo completa si deseas cambiar la contraseña</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="salario" class="form-label">Salario: <span class="text-danger">*</span></label>
                    <input type="number" name="salario" value="{{ $empleado->salario }}" 
                           class="form-control" step="0.01" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="fecha_contratacion" class="form-label">Fecha de Contratación: <span class="text-danger">*</span></label>
                    <input type="date" name="fecha_contratacion" 
                           value="{{ $empleado->fecha_contratacion->format('Y-m-d') }}" 
                           class="form-control" required>
                </div>
                
                <div class="col-md-12 mb-3">
                    <label class="form-label">Habilidades:</label>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="habilidades[]" 
                                       value="PHP" id="php" 
                                       {{ in_array('PHP', $empleado->habilidades ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="php">PHP</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="habilidades[]" 
                                       value="Laravel" id="laravel"
                                       {{ in_array('Laravel', $empleado->habilidades ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="laravel">Laravel</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="habilidades[]" 
                                       value="JavaScript" id="js"
                                       {{ in_array('JavaScript', $empleado->habilidades ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="js">JavaScript</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="habilidades[]" 
                                       value="MySQL" id="mysql"
                                       {{ in_array('MySQL', $empleado->habilidades ?? []) ? 'checked' : '' }}>
                                <label class="form-check-label" for="mysql">MySQL</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12 mb-3">
                    <label for="biografia" class="form-label">Biografía:</label>
                    <textarea class="form-control" name="biografia" rows="4">{{ $empleado->biografia }}</textarea>
                </div>
                
                <div class="col-md-12 mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="activo" id="activo" 
                               value="1" {{ $empleado->activo ? 'checked' : '' }}>
                        <label class="form-check-label" for="activo">Empleado Activo</label>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Actualizar
                    </button>
                    <a href="{{ route('empleados.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection