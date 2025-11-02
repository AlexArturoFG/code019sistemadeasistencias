<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Asistencia;
use App\Models\Empleado;
use App\Models\AsistenciaTipo;
// Usamos el wrapper de Dompdf para evitar problemas con los alias/facades

class ReporteController extends Controller
{
    /**
     * Reporte de asistencias con filtros y paginación
     */
    public function asistencias(Request $request)
    {
        $query = Asistencia::with(['empleado', 'tipo'])->orderByDesc('marcado_en');

        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin    = $request->input('fecha_fin');
        $empleadoId  = $request->input('empleado_id');
        $tipoId      = $request->input('asistencia_tipo_id');

        if ($fechaInicio) {
            $query->whereDate('marcado_en', '>=', $fechaInicio);
        }
        if ($fechaFin) {
            $query->whereDate('marcado_en', '<=', $fechaFin);
        }
        if ($empleadoId) {
            $query->where('empleado_id', $empleadoId);
        }
        if ($tipoId) {
            $query->where('asistencia_tipo_id', $tipoId);
        }

    $perPage = (int) $request->input('per_page', 5);
    if ($perPage < 5) { $perPage = 5; }
    if ($perPage > 200) { $perPage = 200; }
    $asistencias = $query->paginate($perPage)->appends($request->query());

        $empleados = Empleado::orderBy('apepaterno')->orderBy('apmaterno')->orderBy('nombres')->get();
        $tipos = AsistenciaTipo::where('activo', true)->orderBy('nombre')->get();

        return view('admin.reportes.asistencias', [
            'asistencias' => $asistencias,
            'empleados'   => $empleados,
            'tipos'       => $tipos,
            'fechaInicio' => $fechaInicio,
            'fechaFin'    => $fechaFin,
            'empleadoId'  => $empleadoId,
            'tipoId'      => $tipoId,
        ]);
    }

    /**
     * Exportar reporte de asistencias a PDF
     */
    public function asistenciasPdf(Request $request)
    {
        $query = Asistencia::with(['empleado', 'tipo'])->orderByDesc('marcado_en');

        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin    = $request->input('fecha_fin');
        $empleadoId  = $request->input('empleado_id');
        $tipoId      = $request->input('asistencia_tipo_id');

        if ($fechaInicio) {
            $query->whereDate('marcado_en', '>=', $fechaInicio);
        }
        if ($fechaFin) {
            $query->whereDate('marcado_en', '<=', $fechaFin);
        }
        if ($empleadoId) {
            $query->where('empleado_id', $empleadoId);
        }
        if ($tipoId) {
            $query->where('asistencia_tipo_id', $tipoId);
        }

        $rows = $query->get();

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('admin.reportes.asistencias_pdf', [
            'rows'        => $rows,
            'fechaInicio' => $fechaInicio,
            'fechaFin'    => $fechaFin,
            'empleado'    => $empleadoId ? Empleado::find($empleadoId) : null,
            'tipo'        => $tipoId ? AsistenciaTipo::find($tipoId) : null,
        ])->setPaper('a4', 'portrait');

        $file = 'reporte_asistencias'.
            ($fechaInicio ? ('_'.$fechaInicio) : '').
            ($fechaFin ? ('_al_'.$fechaFin) : '').
            '.pdf';

        return $pdf->download($file);
    }

    /**
     * Exportar reporte de asistencias a CSV
     */
    public function asistenciasCsv(Request $request)
    {
        $query = Asistencia::with(['empleado', 'tipo'])->orderByDesc('marcado_en');

        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin    = $request->input('fecha_fin');
        $empleadoId  = $request->input('empleado_id');
        $tipoId      = $request->input('asistencia_tipo_id');

        if ($fechaInicio) {
            $query->whereDate('marcado_en', '>=', $fechaInicio);
        }
        if ($fechaFin) {
            $query->whereDate('marcado_en', '<=', $fechaFin);
        }
        if ($empleadoId) {
            $query->where('empleado_id', $empleadoId);
        }
        if ($tipoId) {
            $query->where('asistencia_tipo_id', $tipoId);
        }

        $filename = 'reporte_asistencias'.
            ($fechaInicio ? ('_'.$fechaInicio) : '').
            ($fechaFin ? ('_al_'.$fechaFin) : '').
            '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($query) {
            $handle = fopen('php://output', 'w');
            // BOM para Excel en Windows
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Fecha/Hora', 'Empleado', 'DNI', 'Tipo', 'Código de barras', 'Observación']);
            $query->chunk(500, function ($chunk) use ($handle) {
                foreach ($chunk as $row) {
                    $empleado = $row->empleado;
                    $nombre = $empleado ? ($empleado->apepaterno.' '.$empleado->apmaterno.', '.$empleado->nombres) : '';
                    $dni = $empleado->DNI ?? '';
                    fputcsv($handle, [
                        optional($row->marcado_en)->format('Y-m-d H:i:s'),
                        $nombre,
                        $dni,
                        $row->tipo->nombre ?? '',
                        $row->codigo_barras,
                        $row->observacion,
                    ]);
                }
            });
            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, $headers);
    }

   
}
