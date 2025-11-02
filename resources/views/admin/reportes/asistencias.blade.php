@extends('layouts.admin')

@section('title')
Reporte de Asistencias
@endsection

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Reporte de Asistencias</h1>

    <div class="card mb-4">
        <div class="card-header">Filtros</div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reportes.asistencias') }}">
                <div class="form-row">
                    <div class="form-group col-md-3">
                        <label for="fecha_inicio">Fecha inicio</label>
                        <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" value="{{ $fechaInicio }}">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="fecha_fin">Fecha fin</label>
                        <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" value="{{ $fechaFin }}">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="empleado_id">Empleado</label>
                        <select class="form-control" id="empleado_id" name="empleado_id">
                            <option value="">-- Todos --</option>
                            @foreach($empleados as $emp)
                                <option value="{{ $emp->id }}" {{ (string)$empleadoId === (string)$emp->id ? 'selected' : '' }}>
                                    {{ $emp->apepaterno }} {{ $emp->apmaterno }}, {{ $emp->nombres }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="asistencia_tipo_id">Tipo</label>
                        <select class="form-control" id="asistencia_tipo_id" name="asistencia_tipo_id">
                            <option value="">-- Todos --</option>
                            @foreach($tipos as $t)
                                <option value="{{ $t->id }}" {{ (string)$tipoId === (string)$t->id ? 'selected' : '' }}>
                                    {{ ucfirst($t->nombre) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                </div>
                <div class="d-flex">
                    <button type="submit" class="btn btn-primary mr-2"><i class="fas fa-search"></i> Filtrar</button>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.reportes.asistencias') }}">Limpiar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="mb-3">
        <form method="GET" action="{{ route('admin.reportes.asistencias.pdf') }}" target="_blank" class="d-inline">
            <input type="hidden" name="fecha_inicio" value="{{ $fechaInicio }}">
            <input type="hidden" name="fecha_fin" value="{{ $fechaFin }}">
            <input type="hidden" name="empleado_id" value="{{ $empleadoId }}">
            <input type="hidden" name="asistencia_tipo_id" value="{{ $tipoId }}">
            <input type="hidden" name="per_page" value="{{ request('per_page', 5) }}">
            <button type="submit" class="btn btn-danger mr-2"><i class="fas fa-file-pdf"></i> Exportar PDF</button>
        </form>
        <form method="GET" action="{{ route('admin.reportes.asistencias.csv') }}" class="d-inline">
            <input type="hidden" name="fecha_inicio" value="{{ $fechaInicio }}">
            <input type="hidden" name="fecha_fin" value="{{ $fechaFin }}">
            <input type="hidden" name="empleado_id" value="{{ $empleadoId }}">
            <input type="hidden" name="asistencia_tipo_id" value="{{ $tipoId }}">
            <input type="hidden" name="per_page" value="{{ request('per_page', 5) }}">
            <button type="submit" class="btn btn-success"><i class="fas fa-file-csv"></i> Exportar CSV</button>
        </form>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <!-- Controles encima de la tabla -->
            <div class="px-3 pt-3">
                <form method="GET" action="{{ route('admin.reportes.asistencias') }}" class="form-inline">
                    <label for="per_page" class="mr-2 mb-2">Por página</label>
                    @php $pp = request('per_page', 5); @endphp
                    <select class="form-control form-control-sm mb-2" id="per_page" name="per_page" onchange="this.form.submit()">
                        @foreach([5,10,25,50,100,200] as $n)
                            <option value="{{ $n }}" {{ (int)$pp === $n ? 'selected' : '' }}>{{ $n }}</option>
                        @endforeach
                    </select>
                    <!-- Preservar filtros actuales -->
                    <input type="hidden" name="fecha_inicio" value="{{ $fechaInicio }}">
                    <input type="hidden" name="fecha_fin" value="{{ $fechaFin }}">
                    <input type="hidden" name="empleado_id" value="{{ $empleadoId }}">
                    <input type="hidden" name="asistencia_tipo_id" value="{{ $tipoId }}">
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th>Fecha/Hora</th>
                            <th>Empleado</th>
                            <th>DNI</th>
                            <th>Tipo</th>
                            <th>Código Barras</th>
                            <th>Observación</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($asistencias as $a)
                            <tr>
                                <td>{{ optional($a->marcado_en)->format('d/m/Y H:i:s') }}</td>
                                <td>
                                    @if($a->empleado)
                                        {{ $a->empleado->apepaterno }} {{ $a->empleado->apmaterno }}, {{ $a->empleado->nombres }}
                                    @endif
                                </td>
                                <td>{{ $a->empleado->DNI ?? '' }}</td>
                                <td>
                                    @php $tipoNombre = strtolower($a->tipo->nombre ?? ''); @endphp
                                    @if($tipoNombre === 'entrada')
                                        <span class="badge badge-success">
                                            <i class="fas fa-sign-in-alt"></i> Entrada
                                        </span>
                                    @elseif($tipoNombre === 'salida')
                                        <span class="badge badge-danger">
                                            <i class="fas fa-sign-out-alt"></i> Salida
                                        </span>
                                    @else
                                        <span class="badge badge-secondary">{{ ucfirst($a->tipo->nombre ?? '') }}</span>
                                    @endif
                                </td>
                                <td>{{ $a->codigo_barras }}</td>
                                <td>{{ $a->observacion }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No hay registros para los filtros seleccionados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($asistencias->hasPages())
            <div class="card-footer">
                {{ $asistencias->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
