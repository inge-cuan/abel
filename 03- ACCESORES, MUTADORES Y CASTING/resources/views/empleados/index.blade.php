@extends('empleados.layout')

@section('content')
<div class="row mb-4">
    <div class="col-lg-12">
        <h2><i class="bi bi-people"></i> Lista de Empleados</h2>
        <p class="text-muted">Demostrando Accesores, Mutadores y Casting en Laravel</p>
    </div>
</div>

<div class="row mb-3">
    <div class="col-lg-12">
        <a class="btn btn-success" href="{{ route('empleados.create') }}">
            <i class="bi bi-plus-circle"></i> Crear Nuevo Empleado
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre Completo</th>
                        <th>Email</th>
                        <th>Salario</th>
                        <th>Antigüedad</th>
                        <th>Estado</th>
                        <th>Habilidades</th>
                        <th width="250px">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($empleados as $empleado)
                    <tr>
                        <td>{{ $empleado->id }}</td>
                        <td>
                            <strong>{{ $empleado->nombre_completo }}</strong>
                            @if($empleado->esSenior())
                                <span class="badge bg-warning text-dark">Senior</span>
                            @endif
                        </td>
                        <td>{{ $empleado->email }}</td>
                        <td><strong>{{ $empleado->salario_formateado }}</strong></td>
                        <td>{{ $empleado->antiguedad }}</td>
                        <td>
                            @if($empleado->activo)
                                <span class="badge bg-success">{{ $empleado->estado }}</span>
                            @else
                                <span class="badge bg-secondary">{{ $empleado->estado }}</span>
                            @endif
                        </td>
                        <td>
                            @if($empleado->habilidades)
                                <span class="badge bg-info text-dark">
                                    {{ count($empleado->habilidades) }} habilidades
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a class="btn btn-info btn-sm" href="{{ route('empleados.show', $empleado->id) }}" title="Ver">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a class="btn btn-primary btn-sm" href="{{ route('empleados.edit', $empleado->id) }}" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('empleados.destroy', $empleado->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" 
                                            onclick="return confirm('¿Estás seguro de eliminar este empleado?')"
                                            title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                            <p class="mt-2">No hay empleados registrados</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="alert alert-info mt-4">
    <h5><i class="bi bi-info-circle"></i> Características demostradas:</h5>
    <ul class="mb-0">
        <li><strong>Accesores:</strong> Nombre completo, salario formateado, antigüedad, estado</li>
        <li><strong>Mutadores:</strong> Password hasheado, salario siempre positivo</li>
        <li><strong>Casting:</strong> Fecha (Carbon), habilidades (array), activo (boolean)</li>
    </ul>
</div>
@endsection