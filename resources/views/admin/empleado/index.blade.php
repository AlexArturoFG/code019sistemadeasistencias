@extends('layouts.admin')

@section('title', 'Empleados')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Empleados</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Listado de Empleados</h6>
        <div>
            <a href="#" id="btnCarnetsPdf" data-base-url="{{ route('empleado.carnets.pdf') }}" class="btn btn-danger btn-sm mr-2" title="Genera todos; si hay búsqueda, solo los filtrados (todas las páginas)">
                <i class="fas fa-id-card"></i> Carnets PDF
            </a>
            <a href="{{ route('empleado.export.csv') }}" class="btn btn-success btn-sm mr-2">
                <i class="fas fa-file-csv"></i> Exportar CSV
            </a>
            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalAgregarEmpleado">
                Agregar nuevo
            </button>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-2 text-muted small">
            <i class="fas fa-info-circle"></i>
            El botón "Carnets PDF" genera carnets de todos los empleados. Si aplicas un filtro en la tabla, generará solo los que coinciden con la búsqueda (considera todas las páginas del resultado).
        </div>
        <div class="table-responsive">
            <table class="table table-bordered" id="tablaEmpleados" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre Completo</th>
                        <th>DNI</th>
                        <th>Código de Barras</th>
                        <th>Visualización CODE 39</th>
                        <th>Sexo</th>
                        <th>Activo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($empleados as $empleado)
                        <tr>
                            <td>{{ $empleado->id }}</td>
                            <td>{{ $empleado->nombres }} {{ $empleado->apepaterno }} {{ $empleado->apmaterno }}</td>
                            <td>{{ $empleado->DNI }}</td>
                            <td>{{ $empleado->CodigoDeBarras }}</td>
                            <td>
                                @php
                                    $raw = $empleado->CodigoDeBarras ?: (string)$empleado->id;
                                    $clean = strtoupper(preg_replace('/[^A-Z0-9 \-\.$\/\+%]/', '', (string)$raw));
                                @endphp
                                <svg class="barcode" id="barcode-{{ $empleado->id }}" data-value="{{ $clean }}"></svg>
                            </td>
                            <td>{{ $empleado->sexo->sexo ?? '' }}</td>
                            <td>
                                @if ($empleado->activo)
                                    <span class="badge badge-success">Activo</span>
                                @else
                                    <span class="badge badge-secondary">Desactivado</span>
                                @endif
                            </td>
                            <td>
                                <a href="#" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEditarEmpleado{{ $empleado->id }}">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#modalEliminarEmpleado{{ $empleado->id }}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Agregar -->
<div class="modal fade" id="modalAgregarEmpleado" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="{{ route('empleado.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Agregar Empleado</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nombres">Nombres</label>
                        <input type="text" name="nombres" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="apepaterno">Apellido Paterno</label>
                        <input type="text" name="apepaterno" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="apmaterno">Apellido Materno</label>
                        <input type="text" name="apmaterno" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="DNI">DNI</label>
                        <input type="text" name="DNI" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="CodigoDeBarras">Código de Barras (CODE 39)</label>
                        <input type="text" name="CodigoDeBarras" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="sexo_id">Sexo</label>
                        <select name="sexo_id" class="form-control" required>
                            <option value="">Seleccione...</option>
                            @foreach ($sexos as $sexo)
                                <option value="{{ $sexo->id }}">{{ $sexo->sexo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group form-check">
                        <input type="hidden" name="activo" value="0">
                        <input type="checkbox" name="activo" value="1" class="form-check-input" id="activoNuevo">
                        <label class="form-check-label" for="activoNuevo">Activo</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modales Editar y Eliminar -->
@foreach ($empleados as $empleado)
<!-- Modal Editar -->
<div class="modal fade" id="modalEditarEmpleado{{ $empleado->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="{{ route('empleado.update', $empleado->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Empleado</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nombres">Nombres</label>
                        <input type="text" name="nombres" class="form-control" value="{{ $empleado->nombres }}" required>
                    </div>
                    <div class="form-group">
                        <label for="apepaterno">Apellido Paterno</label>
                        <input type="text" name="apepaterno" class="form-control" value="{{ $empleado->apepaterno }}" required>
                    </div>
                    <div class="form-group">
                        <label for="apmaterno">Apellido Materno</label>
                        <input type="text" name="apmaterno" class="form-control" value="{{ $empleado->apmaterno }}" required>
                    </div>
                    <div class="form-group">
                        <label for="DNI">DNI</label>
                        <input type="text" name="DNI" class="form-control" value="{{ $empleado->DNI }}" required>
                    </div>
                    <div class="form-group">
                        <label for="CodigoDeBarras">Código de Barras CODE 39</label>
                        <input type="text" name="CodigoDeBarras" class="form-control" value="{{ $empleado->CodigoDeBarras }}">
                    </div>
                    <div class="form-group">
                        <label for="sexo_id">Sexo</label>
                        <select name="sexo_id" class="form-control" required>
                            @foreach ($sexos as $sexo)
                                <option value="{{ $sexo->id }}" {{ $empleado->sexo_id == $sexo->id ? 'selected' : '' }}>{{ $sexo->sexo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <input type="hidden" name="activo" value="0">
                    <div class="form-group form-check">
                        <input type="checkbox" name="activo" value="1" class="form-check-input" id="activo{{ $empleado->id }}" {{ $empleado->activo ? 'checked' : '' }}>
                        <label class="form-check-label" for="activo{{ $empleado->id }}">Activo</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Eliminar -->
<div class="modal fade" id="modalEliminarEmpleado{{ $empleado->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="{{ route('empleado.destroy', $empleado->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Eliminar Empleado</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    ¿Estás seguro de que deseas eliminar al empleado <strong>{{ $empleado->nombres }} {{ $empleado->apepaterno }}</strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endforeach


@section('scripts')
@if (session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: '¡Éxito!',
        text: '{{ session('success') }}',
        confirmButtonColor: '#3085d6',
        confirmButtonText: 'Aceptar',
        timer: 2500, // Desaparece después de 2.5 segundos
        timerProgressBar: true,
        showConfirmButton: false
    });
</script>
@endif
@endsection

@push('scripts')
<script src="{{ asset('js/jsbarcode/JsBarcode.all.min.js') }}"></script>
<script>
    $(document).ready(function () {
        const table = $('#tablaEmpleados').DataTable({
            language: {
                search: "Buscar:",
                lengthMenu: "Mostrar _MENU_ registros",
                info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                infoEmpty: "Mostrando 0 a 0 de 0 registros",
                zeroRecords: "No se encontraron resultados",
                emptyTable: "No hay datos disponibles en la tabla",
                paginate: {
                    first: "Primero",
                    previous: "Anterior",
                    next: "Siguiente",
                    last: "Último"
                }
            }
        });
        function renderBarcodes(){
            if (!window.JsBarcode) return;
            document.querySelectorAll('svg.barcode').forEach(function(el){
                const clean = el.getAttribute('data-value') || '';
                if (!clean) return;
                try {
                    JsBarcode(el, clean, {
                        format: 'CODE39',
                        lineColor: '#000',
                        width: 2,
                        height: 40,
                        displayValue: true,
                        text: `*${clean}*`
                    });
                } catch (e) { /* noop */ }
            });
        }
        renderBarcodes();
        table.on('draw.dt', function(){ renderBarcodes(); });
        
        // Generar Carnets PDF: todos por defecto; si hay búsqueda aplicada, solo filtrados
        $('#btnCarnetsPdf').on('click', function(e){
            e.preventDefault();
            const baseUrl = $(this).data('base-url');
            const total = table.rows().count();
            const idxApi = table.rows({ search: 'applied' }).indexes();
            const idxs = idxApi.toArray();
            const filtered = idxs.length;

            // Si no hay filtro (mismos registros), abrir sin parámetros (todos)
            if (filtered === total) {
                window.open(baseUrl, '_blank');
                return;
            }

            // Construir ids[] con los IDs de la primera columna de cada fila filtrada
            const params = new URLSearchParams();
            for (const idx of idxs) {
                let idCell = table.cell(idx, 0).data();
                if (typeof idCell === 'string') {
                    idCell = idCell.replace(/<[^>]*>/g, '').trim();
                }
                const id = parseInt(idCell, 10);
                if (!isNaN(id)) {
                    params.append('ids[]', String(id));
                }
            }

            const url = `${baseUrl}?${params.toString()}`;
            window.open(url, '_blank');
        });
        
    });
</script>
@endpush
@endsection
