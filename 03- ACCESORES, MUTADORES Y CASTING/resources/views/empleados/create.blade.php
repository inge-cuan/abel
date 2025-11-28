@extends('empleados.layout')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h2><i class="bi bi-person-plus"></i> Crear Nuevo Empleado</h2>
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
        <form action="{{ route('empleados.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nombre" class="form-label">Nombre: <span class="text-danger">*</span></label>
                    <input type="text" name="nombre" class="form-control" placeholder="Juan" 
                           value="{{ old('nombre') }}" required>
                    <small class="text-muted">Se guardará en minúsculas, se mostrará en MAYÚSCULAS</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="apellido" class="form-label">Apellido: <span class="text-danger">*</span></label>
                    <input type="text" name="apellido" class="form-control" placeholder="Pérez" 
                           value="{{ old('apellido') }}" required>
                    <small class="text-muted">Se mostrará capitalizado</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email: <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="juan@example.com" 
                           value="{{ old('email') }}" required>
                    <small class="text-muted">Se guardará en minúsculas automáticamente</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">Contraseña: <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="••••••" required>
                    <small class="text-muted">Se hasheará automáticamente (Mutador)</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="salario" class="form-label">Salario: <span class="text-danger">*</span></label>
                    <input type="number" name="salario" class="form-control" placeholder="5000.00" 
                           step="0.01" value="{{ old('salario') }}" required>
                    <small class="text-muted">Siempre será positivo (Mutador)</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="fecha_contratacion" class="form-label">Fecha de Contratación: <span class="text-danger">*</span></label>
                    <input type="date" name="fecha_contratacion" class="form-control" 
                           value="{{ old('fecha_contratacion', date('Y-m-d')) }}" required>
                    <small class="text-muted">Se convertirá a Carbon (Casting)</small>
                </div>
                
                <div class="col-md-12 mb-3">
                    <label class="form-label">Habilidades:</label>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="habilidades[]" value="PHP" id="php">
                                <label class="form-check-label" for="php">PHP</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="habilidades[]" value="Laravel" id="laravel">
                                <label class="form-check-label" for="laravel">Laravel</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="habilidades[]" value="JavaScript" id="js">
                                <label class="form-check-label" for="js">JavaScript</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="habilidades[]" value="MySQL" id="mysql">
                                <label class="form-check-label" for="mysql">MySQL</label>
                            </div>
                        </div>
                    </div>
                    <small class="text-muted">Se guardarán como JSON, se obtendrán como array (Casting)</small>
                </div>
                
                <div class="col-md-12 mb-3">
                    <label for="biografia" class="form-label">Biografía:</label>
                    <textarea class="form-control" name="biografia" placeholder="Cuéntanos sobre el empleado..." 
                              rows="4">{{ old('biografia') }}</textarea>
                    <small class="text-muted">Opcional - Se puede ver resumida con un Accesor</small>
                </div>
                
                <div class="col-md-12 mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="activo" id="activo" 
                               value="1" {{ old('activo', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="activo">Empleado Activo</label>
                    </div>
                    <small class="text-muted">Se guarda como tinyint, se obtiene como boolean (Casting)</small>
                </div>
                
                <div class="col-md-12">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Guardar Empleado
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