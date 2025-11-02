<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Asistencias</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h1 { font-size: 18px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #333; padding: 6px; }
        th { background: #eee; }
        .small { color: #666; font-size: 11px; }
    .badge { display: inline-block; padding: 2px 6px; border-radius: 4px; color: #fff; font-size: 11px; }
    .badge-success { background: #28a745; }
    .badge-danger { background: #dc3545; }
    .badge-secondary { background: #6c757d; }
    </style>
    </head>
<body>
    <h1>Reporte de Asistencias</h1>
    <p class="small">
        Rango: {{ $fechaInicio ?? '—' }} {{ $fechaFin ? ' al '.$fechaFin : '' }}<br>
        @if($empleado) Empleado: {{ $empleado->apepaterno }} {{ $empleado->apmaterno }}, {{ $empleado->nombres }}<br>@endif
        @if($tipo) Tipo: {{ ucfirst($tipo->nombre) }} @endif
    </p>
    <table>
        <thead>
            <tr>
                <th>Fecha/Hora</th>
                <th>Empleado</th>
                <th>DNI</th>
                <th>Tipo</th>
                <th>Código</th>
                <th>Observación</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $a)
                <tr>
                    <td>{{ optional($a->marcado_en)->format('d/m/Y H:i:s') }}</td>
                    <td>
                        @if($a->empleado)
                            {{ $a->empleado->apepaterno }} {{ $a->empleado->apmaterno }}, {{ $a->empleado->nombres }}
                        @endif
                    </td>
                    <td>{{ $a->empleado->DNI ?? '' }}</td>
                    <td>
                        <?php $tipo = strtolower($a->tipo->nombre ?? ''); ?>
                        @if($tipo === 'entrada')
                            <span class="badge badge-success">Entrada</span>
                        @elseif($tipo === 'salida')
                            <span class="badge badge-danger">Salida</span>
                        @else
                            <span class="badge badge-secondary">{{ ucfirst($a->tipo->nombre ?? '') }}</span>
                        @endif
                    </td>
                    <td>{{ $a->codigo_barras }}</td>
                    <td>{{ $a->observacion }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
