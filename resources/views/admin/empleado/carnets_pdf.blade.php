<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carnets de Empleados</title>
    <style>
        /* Página A4 con margen pequeño */
        @page { margin: 8mm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9pt; }

    /* Lienzo: múltiples carnets por A4 (inline-block para mejor soporte en PDF) */
    .grid { display: block; font-size: 0; }

        /* Paleta corporativa */
        .c-primary { color: #1f3a63; }
        .bg-primary { background: #1f3a63; }
        .bg-soft { background: #f7f9fc; }
        .bg-accent { background: #e8eef6; }

        /* CR80: 85.6mm x 54mm */
        .card {
            width: 85.6mm;
            height: 50mm;
            background: #f7f9fc;
            border: 0.6pt solid #d1d9e6;
            border-radius: 3.5mm;
            padding: 0;
            margin: 2.5mm;
            box-sizing: border-box;
            display: inline-block; /* clave para que se ubiquen lado a lado */
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            break-inside: avoid; page-break-inside: avoid; /* evitar cortes */
            position: relative;
            vertical-align: top; /* alinear en la parte superior de la fila */
            font-size: 9pt; /* restablecer fuente (porque .grid la pone en 0) */
        }

        /* Barra superior corporativa */
        .top {
            display: flex; align-items: center; justify-content: center;
            background: #1f3a63; color: #fff; padding: 2mm;
        }
        .brand { display: flex; align-items: center; flex-direction: column; gap: 1mm; }
        .logo { display:flex; align-items:center; justify-content:center; }
        .logo-img { height: 10mm; width: auto; display: block; }
        .logo-fallback {
            width: 12mm; height: 12mm; border-radius: 50%; background:#fff; color:#1f3a63;
            display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:8pt;
            border: 0.4mm solid rgba(255,255,255,0.85);
        }
        .org { font-weight: 700; font-size: 8pt; line-height:1.1; text-align:center; color:#fff; }
        .status { font-size: 6.5pt; padding: 0.6mm 2.4mm; border-radius: 10px; font-weight: 700; }
        .status.activo { background: #28a745; color:#fff; }
        .status.inactivo { background: #6c757d; color:#fff; }

        /* Cuerpo */
        .body { padding: 2mm; position: relative; }
        .accent-right { position: absolute; top: 0; right: 0; width: 0mm; height: 100%; background: #e8eef6; }

        .info { margin-top: 0.5mm; position: relative; z-index: 1; }
        .line-1 {
            font-size: 9pt; font-weight: 700; color:#0f213a; line-height: 1.2;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
            display: flex; align-items: center;
        }
        .line-2 {
            font-size: 7pt; color:#2f3b52; margin-top: 0.6mm;
            display: flex; align-items: center; flex-wrap: nowrap;
        }
        .ico { width: 3.6mm; height: 3.6mm; margin-right: 1mm; display: inline-block; }

        /* Código de barras */
        .barcode { text-align:center; margin: 1mm 2mm 0 2mm; position: relative; z-index: 1; }
        .barcode img { width: 100%; height: auto; max-height: 16mm; display: block; }
        .code-text { font-size: 6pt; margin-top: 0.2mm; color:#0f213a; }

        /* Pie */
        .footer { font-size: 6pt; color:#4f5d78; text-align:right; padding: 0 2mm 2mm 2mm; }
    </style>
</head>
<body>
<div class="grid">
    @foreach($empleados as $e)
        @php
            // Valor para Code 39: solo caracteres válidos y en mayúsculas
            $raw = $e->CodigoDeBarras ?: (string)$e->id;
            $clean = strtoupper(preg_replace('/[^A-Z0-9 \-\.$\/\+%]/', '', (string)$raw));
            if ($clean === '') { $clean = (string)$e->id; }
            $text = "*{$clean}*"; // Mostrar con asteriscos, no codificarlos nuevamente
        @endphp

        <div class="card">
            <div class="top">
                <div class="brand">
                
                    <div class="org">Rueda Asistencia<br><span style="font-weight:400; color:#d6deec; font-size:6.5pt;">Carnet de empleado</span></div>
                </div>
               
            </div>

            <div class="body">
                <div class="accent-right"></div>
                <div class="info">
                    <!-- Línea 1: Nombres + Apellidos con icono -->
                    <div class="line-1">
                        <svg class="ico" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="12" cy="8" r="3.5" fill="#1f3a63"/>
                            <path d="M4 20c0-4 4-6 8-6s8 2 8 6" fill="#1f3a63"/>
                        </svg>
                        {{ trim(($e->nombres ?? '').' '.($e->apepaterno ?? '').' '.($e->apmaterno ?? '')) }}
                    </div>
                    <!-- Línea 2: DNI y Sexo en una sola línea con icono -->
                    <div class="line-2">
                        <svg class="ico" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <rect x="3" y="5" width="18" height="14" rx="2" fill="#1f3a63"/>
                            <rect x="6" y="9" width="8" height="2" fill="#ffffff"/>
                            <rect x="6" y="12" width="6" height="2" fill="#ffffff"/>
                        </svg>
                        DNI: {{ $e->DNI }}
                        @php $sexoTxt = $e->sexo->sexo ?? ''; @endphp
                        @if($sexoTxt !== '')
                            &nbsp;&nbsp;•&nbsp;&nbsp;Sexo: {{ $sexoTxt }}
                        @endif
                    </div>
                </div>
            </div>

            <div class="barcode">
                @if(!empty($barcodes[$e->id]))
                    <img src="{{ $barcodes[$e->id] }}" alt="Código de Barras">
                    <div class="code-text">{{ $text }}</div>
                @else
                    <div class="code-text" style="color:#999;">Sin código disponible</div>
                @endif
            </div>

            <div class="footer">Emitido: {{ now()->format('d/m/Y') }}</div>
        </div>
    @endforeach
</div>
</body>
</html>
