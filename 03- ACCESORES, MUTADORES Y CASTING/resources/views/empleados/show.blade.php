@extends('empleados.layout')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h2><i class="bi bi-person-badge"></i> Detalle del Empleado</h2>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <a class="btn btn-secondary mb-3" href="{{ route('empleados.index') }}">
            <i class="bi bi-arrow-left"></i> Regresar
        </a>
        <a class="btn btn-primary mb-3" href="{{ route('empleados.edit', $empleado->id) }}">
            <i class="bi bi-pencil"></i> Editar
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">
                    <i class="bi bi-person-circle"></i> {{ $empleado->nombre_completo }}
                    @if($empleado->esSenior())
                        <span class="badge bg-warning text-dark">Senior</span>
                    @endif
                </h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <td width="30%"><strong><i class="bi bi-hash"></i> ID:</strong></td>
                            <td>{{ $empleado->id }}</td>
                        </tr>
                        <tr>
                            <td><strong><i class="bi bi-person"></i> Nombre:</strong></td>
                            <td>{{ $empleado->nombre }}</td>
                            <td><span class="badge bg-info">Accesor: MAYÚSCULAS</span></td>
                        </tr>
                        <tr>
                            <td><strong><i class="bi bi-person"></i> Apellido:</strong></td>
                            <td>{{ $empleado->apellido }}</td>
                            <td><span class="badge bg-info">Accesor: Capitalizado</span></td>
                        </tr>
                        <tr>
                            <td><strong><i class="bi bi-person-lines-fill"></i> Nombre Completo:</strong></td>
                            <td>{{ $empleado->nombre_completo }}</td>
                            <td><span class="badge bg-success">Accesor Virtual</span></td>
                        </tr>
                        <tr>
                            <td><strong><i class="bi bi-envelope"></i> Email:</strong></td>
                            <td>{{ $empleado->email }}</td>
                            <td><span class="badge bg-info">Accesor: minúsculas</span></td>
                        </tr>
                        <tr>
                            <td><strong><i class="bi bi-cash"></i> Salario:</strong></td>
                            <td>{{ $empleado->salario_formateado }}</td>
                            <td><span class="badge bg-success">Accesor: Formateado</span></td>
                        </tr>
                        <tr>
                            <td><strong><i class="bi bi-calendar-check"></i> Fecha Contratación:</strong></td>
                            <td>{{ $empleado->fecha_contratacion->format('d/m/Y') }}</td>
                            <td><span class="badge bg-warning text-dark">Casting: Carbon</span></td>
                        </tr>
                        <tr>
                            <td><strong><i class="bi bi-clock-history"></i> Antigüedad:</strong></td>
                            <td>{{ $empleado->antiguedad }}</td>
                            <td><span class="badge bg-success">Accesor Calculado</span></td>
                        </tr>
                        <tr>
                            <td><strong><i class="bi bi-toggle-on"></i> Estado:</strong></td>
                            <td>
                                @if($empleado->activo)
                                    <span class="badge bg-success">{{ $empleado->estado }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ $empleado->estado }}</span>
                                @endif
                            </td>
                            <td><span class="badge bg-warning text-dark">Casting: Boolean</span></td>
                        </tr>
                        <tr>
                            <td><strong><i class="bi bi-tools"></i> Habilidades:</strong></td>
                            <td>
                                @if($empleado->habilidades && count($empleado->habilidades) > 0)
                                    @foreach($empleado->habilidades as $habilidad)
                                        <span class="badge bg-primary">{{ $habilidad }}</span>
                                    @endforeach
                                @else
                                    <span class="text-muted">No especificadas</span>
                                @endif
                            </td>
                            <td><span class="badge bg-warning text-dark">Casting: Array</span></td>
                        </tr>
                        @if($empleado->biografia)
                        <tr>
                            <td><strong><i class="bi bi-card-text"></i> Biografía Corta:</strong></td>
                            <td colspan="2">
                                {{ $empleado->biografia_corta }}
                                <span class="badge bg-success">Accesor: Resumida</span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong><i class="bi bi-file-text"></i> Biografía Completa:</strong></td>
                            <td colspan="2">{{ $empleado->biografia }}</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Card de Aumento de Salario -->
        <div class="card mb-3">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0"><i class="bi bi-graph-up-arrow"></i> Aumentar Salario</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('empleados.aumentar-salario', $empleado->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="porcentaje" class="form-label">Porcentaje de aumento:</label>
                        <div class="input-group">
                            <input type="number" name="porcentaje" class="form-control" 
                                   placeholder="10" min="0" max="100" step="0.1" required>
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-arrow-up-circle"></i> Aplicar Aumento
                    </button>
                </form>
            </div>
        </div>

        <!-- Info Card -->
        <div class="card">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="bi bi-info-circle"></i> Información</h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="bi bi-check-circle text-success"></i> 
                        <strong>Empleado Senior:</strong> 
                        {{ $empleado->esSenior() ? 'Sí' : 'No' }}
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-calendar3"></i> 
                        <strong>Registrado:</strong><br>
                        <small>{{ $empleado->created_at->diffForHumans() }}</small>
                    </li>
                    <li>
                        <i class="bi bi-pencil-square"></i> 
                        <strong>Última actualización:</strong><br>
                        <small>{{ $empleado->updated_at->diffForHumans() }}</small>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-light border mt-4">
    <h5><i class="bi bi-lightbulb"></i> Conceptos Demostrados en Esta Vista:</h5>
    <div class="row">
        <div class="col-md-4">
            <h6 class="text-success">Accesores</h6>
            <ul>
                <li>Nombre completo (virtual)</li>
                <li>Salario formateado</li>
                <li>Antigüedad calculada</li>
                <li>Biografía resumida</li>
                <li>Estado textual</li>
            </ul>
        </div>
        <div class="col-md-4">
            <h6 class="text-warning">Casting</h6>
            <ul>
                <li>Fecha → Carbon</li>
                <li>Activo → Boolean</li>
                <li>Habilidades → Array</li>
                <li>Salario → Decimal</li>
            </ul>
        </div>
        <div class="col-md-4">
            <h6 class="text-primary">Mutadores</h6>
            <ul>
                <li>Password hasheado</li>
                <li>Salario siempre positivo</li>
                <li>Email en minúsculas</li>
            </ul>
        </div>
    </div>
</div>
@endsection