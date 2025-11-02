<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Sexo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Picqer\Barcode\BarcodeGeneratorSVG;

class EmpleadoController extends Controller
{

    /**
     * Muestra la lista de empleados.
     */
    public function index()
    {
        $empleados = Empleado::with('sexo')->get();
        $sexos = Sexo::where('activo', true)->get();
        return view('admin.empleado.index', compact('empleados', 'sexos'));
    }

    /**
     * Guarda un nuevo empleado.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombres'        => 'required|string|max:100',
            'apepaterno'     => 'required|string|max:100',
            'apmaterno'      => 'required|string|max:100',
            'DNI'            => 'required|string|max:15|unique:empleado,DNI',
            'CodigoDeBarras' => 'nullable|string|max:255',
            'sexo_id'        => 'required|exists:sexo,id',
            'activo'         => 'boolean',
        ]);

        Empleado::create($request->only([
            'nombres', 'apepaterno', 'apmaterno', 'DNI', 'CodigoDeBarras', 'sexo_id', 'activo'
        ]));

        return redirect()->back()->with('success', 'Empleado creado correctamente.');
    }

    /**
     * Actualiza un empleado existente.
     */
    public function update(Request $request, $id)
    {
        $empleado = Empleado::findOrFail($id);

        $request->validate([
            'nombres'        => 'required|string|max:100',
            'apepaterno'     => 'required|string|max:100',
            'apmaterno'      => 'required|string|max:100',
            'DNI'            => 'required|string|max:15|unique:empleado,DNI,' . $id,
            'CodigoDeBarras' => 'nullable|string|max:255',
            'sexo_id'        => 'required|exists:sexo,id',
            'activo'         => 'boolean',
        ]);

        $empleado->update($request->only([
            'nombres', 'apepaterno', 'apmaterno', 'DNI', 'CodigoDeBarras', 'sexo_id', 'activo'
        ]));

        return redirect()->back()->with('success', 'Empleado actualizado correctamente.');
    }

    /**
     * Elimina un empleado.
     */
    public function destroy($id)
    {
        Empleado::destroy($id);
        return redirect()->back()->with('success', 'Empleado eliminado correctamente.');
    }

    /**
     * Exporta los empleados a CSV (para impresión / carnets)
     */
    public function exportCsv(Request $request)
    {
        $filename = 'empleados_'.now()->format('Ymd_His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $query = Empleado::with('sexo')->orderBy('apepaterno')->orderBy('apmaterno')->orderBy('nombres');

        $callback = function () use ($query) {
            $handle = fopen('php://output', 'w');
            // BOM para Excel (Windows)
            fwrite($handle, "\xEF\xBB\xBF");
            // Encabezados del CSV
            fputcsv($handle, [
                'ID', 'Nombres', 'Apellido Paterno', 'Apellido Materno', 'Nombre Completo',
                'DNI', 'CodigoDeBarras', 'Sexo', 'Activo'
            ]);

            $query->chunk(500, function ($chunk) use ($handle) {
                foreach ($chunk as $e) {
                    $nombreCompleto = trim($e->nombres.' '.$e->apepaterno.' '.$e->apmaterno);
                    fputcsv($handle, [
                        $e->id,
                        $e->nombres,
                        $e->apepaterno,
                        $e->apmaterno,
                        $nombreCompleto,
                        $e->DNI,
                        $e->CodigoDeBarras,
                        $e->sexo->sexo ?? '',
                        $e->activo ? 'Sí' : 'No',
                    ]);
                }
            });
            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, $headers);
    }

    /**
     * Genera un PDF imprimible con carnets de empleados, incluyendo código de barras.
     * Parámetros opcionales: ids[] (array de IDs para filtrar)
     */
    public function carnetsPdf(Request $request)
    {
        $ids = $request->input('ids');
        $query = Empleado::query();
        if (is_array($ids) && !empty($ids)) {
            $query->whereIn('id', $ids);
        }
        $empleados = $query->orderBy('apepaterno')->orderBy('apmaterno')->orderBy('nombres')->get();

    // Generar barcodes en memoria (SVG y PNG) para incrustar en el PDF - Formato CODE 39
    $generatorPng = new BarcodeGeneratorPNG();
    $generatorSvg = new BarcodeGeneratorSVG();
    $barcodes = [];
    $barcodesSvg = [];
        foreach ($empleados as $e) {
            // Limpiar y preparar el valor para CODE39 (A-Z, 0-9, espacio, - . $ / + %)
            $raw = $e->CodigoDeBarras ?: (string) $e->id; // fallback por si no hay código
            $clean = strtoupper(preg_replace('/[^A-Z0-9 \-\.$\/\+%]/', '', (string) $raw));
            if ($clean === '') {
                $clean = (string) $e->id;
            }
            // En CODE39 los asteriscos se usan como start/stop visualmente; no deben ir en el valor codificado
            $value = $clean;
            try {
                // PNG (respaldo)
                $pngData = $generatorPng->getBarcode($value, $generatorPng::TYPE_CODE_39, 1.6, 40);
                $barcodes[$e->id] = 'data:image/png;base64,'.base64_encode($pngData);
            } catch (\Throwable $th) {
                $barcodes[$e->id] = null;
            }
            try {
                // SVG preferido en PDF por nitidez y ajuste
                $barcodesSvg[$e->id] = $generatorSvg->getBarcode($value, $generatorSvg::TYPE_CODE_39, 1.2, 40);
            } catch (\Throwable $th) {
                $barcodesSvg[$e->id] = null;
            }
        }

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('admin.empleado.carnets_pdf', [
            'empleados' => $empleados,
            'barcodes'  => $barcodes,
            'barcodesSvg' => $barcodesSvg,
        ])->setPaper('a4', 'portrait');

        $filename = 'carnets_empleados_'.now()->format('Ymd_His').'.pdf';
        return $pdf->download($filename);
    }

}
