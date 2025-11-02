<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\AsistenciaTipo;
use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AsistenciaController extends Controller
{
    /**
     * Listado simple de asistencias (opcional: para futura vista)
     */
    public function index()
    {
        $asistencias = Asistencia::with(['empleado', 'tipo'])
            ->orderByDesc('marcado_en')
            ->paginate(20);

        $tipos = AsistenciaTipo::where('activo', true)->get();
        // Nota: Puedes crear la vista admin.asistencia.index cuando lo necesites
        return view('admin.asistencia.index', compact('asistencias', 'tipos'));
    }

    /**
     * Registra una marcación de asistencia.
     * Acepta:
     * - empleado_id o codigo_barras (para resolver el empleado)
     * - asistencia_tipo_id o tipo ("entrada"|"salida")
     * - marcado_en (opcional, por defecto now())
     * - observacion (opcional)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'empleado_id'        => 'nullable|exists:empleado,id',
            'codigo_barras'      => 'nullable|string|max:255',
            'asistencia_tipo_id' => 'nullable|exists:asistencia_tipo,id',
            'tipo'               => 'nullable|in:entrada,salida',
            'marcado_en'         => 'nullable|date',
            'observacion'        => 'nullable|string',
        ]);

        // Resolver empleado por empleado_id o codigo_barras
        $empleado = null;
        if (!empty($validated['empleado_id'] ?? null)) {
            $empleado = Empleado::find($validated['empleado_id']);
        } elseif (!empty($validated['codigo_barras'] ?? null)) {
            $empleado = Empleado::where('CodigoDeBarras', $validated['codigo_barras'])->first();
        }

        if (!$empleado) {
            return back()->with('error', 'No se pudo determinar el empleado (empleado_id o codigo_barras requerido).')->withInput();
        }

        // Resolver tipo por id o por nombre
        $tipoId = $validated['asistencia_tipo_id'] ?? null;
        if (!$tipoId && !empty($validated['tipo'] ?? null)) {
            $tipo = AsistenciaTipo::where('nombre', $validated['tipo'])->first();
            if ($tipo) {
                $tipoId = $tipo->id;
            }
        }
        if (!$tipoId) {
            return back()->with('error', 'Debe indicar el tipo de asistencia (asistencia_tipo_id o tipo: entrada/salida).')->withInput();
        }

        $marcadoEn = $validated['marcado_en'] ?? now();

        // Regla: solo una ENTRADA y una SALIDA por empleado por día
        $tipoModel = AsistenciaTipo::find($tipoId);
        if ($tipoModel) {
            $nombreTipo = strtolower($tipoModel->nombre);
            if (in_array($nombreTipo, ['entrada', 'salida'], true)) {
                $fecha = Carbon::parse($marcadoEn)->toDateString();
                $yaExiste = Asistencia::where('empleado_id', $empleado->id)
                    ->where('asistencia_tipo_id', $tipoId)
                    ->whereDate('marcado_en', $fecha)
                    ->exists();
                if ($yaExiste) {
                    $label = strtoupper($nombreTipo);
                    return back()->with('error', "Ya registró una {$label} hoy (".$fecha.").")->withInput();
                }
            }
        }

        Asistencia::create([
            'empleado_id'        => $empleado->id,
            'asistencia_tipo_id' => $tipoId,
            'marcado_en'         => $marcadoEn,
            'codigo_barras'      => $validated['codigo_barras'] ?? $empleado->CodigoDeBarras,
            'observacion'        => $validated['observacion'] ?? null,
        ]);

        return back()->with('success', 'Marcación registrada correctamente.');
    }
}
