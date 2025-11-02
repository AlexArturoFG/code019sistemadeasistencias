<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Asistencia - Registro</title>
  <!-- Fonts & Icons -->
  <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
  <!-- SB Admin 2 CSS (Bootstrap included) -->
  <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
  <style>
    body { background-color: #f8f9fc; }
    /* Mejoras visuales */
    .header-title i { color: #4e73df; }
    .icon-input .input-group-text { background: #f8f9fc; color: #4e73df; border-color: #e3e6f0; }
    .icon-input .form-control { border-left: 0; }
    .digital-clock { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; letter-spacing: .5px; }
    .card-header { background: linear-gradient(90deg, #f8f9fc, #eef2ff); }
  </style>
  @stack('styles')
  @yield('styles')
  <link rel="icon" href="{{ asset('favicon.ico') }}">
  <meta name="robots" content="noindex, nofollow">
  <meta name="referrer" content="same-origin">
  <meta name="color-scheme" content="light">
  <meta name="theme-color" content="#4e73df">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="default">
  <meta name="format-detection" content="telephone=no">
  <meta name="HandheldFriendly" content="true">
  <meta name="MobileOptimized" content="320">
  <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
</head>
<body>
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-10">
        <h1 class="h3 mb-4 text-gray-800 header-title"><i class="fas fa-user-check mr-2"></i> Registro de Asistencia -TOTES</h1>

        <div class="card shadow mb-4">
          <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-calendar-check mr-2"></i> Marcar asistencia</h6>
          </div>
          <div class="card-body">
            @if(session('success'))
              <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
            @endif
            @if(session('error'))
              <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-triangle mr-2"></i>{{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
            @endif

            @if ($errors->any())
              <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-times-circle mr-2"></i>
                <ul class="mb-0 d-inline">
                  @foreach ($errors->all() as $error)
                    <li class="mb-0">{{ $error }}</li>
                  @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
            @endif

            <form action="{{ route('asistencia.store') }}" method="POST" class="row g-3" id="form-asistencia">
              @csrf

              <div class="col-12 col-md-6">
                <label class="form-label">
                  Código de Barras
                  <i class="fas fa-info-circle text-muted ml-1" data-toggle="tooltip" title="Escanee el código "></i>
                </label>
                <div class="input-group icon-input">
                  <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                  </div>
                  <input
                    type="password"
                    name="codigo_barras"
                    value="{{ old('codigo_barras') }}"
                    class="form-control"
                    placeholder="Escanee el código de barras"
                    autofocus
                    autocomplete="off"
                    autocorrect="off"
                    autocapitalize="off"
                    spellcheck="false"
                  >
                </div>
              </div>

              <div class="col-12 col-md-6">
                <label class="form-label">
                  Tipo
                  <i class="fas fa-info-circle text-muted ml-1" data-toggle="tooltip" title="Seleccione el tipo de marcación."></i>
                </label>
                <div class="input-group icon-input">
                  <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-list-alt"></i></span>
                  </div>
                  <select name="asistencia_tipo_id" class="form-control" required>
                  
                    @foreach($tipos as $t)
                      <option value="{{ $t->id }}" {{ old('asistencia_tipo_id') == $t->id ? 'selected' : '' }}>{{ ucfirst($t->nombre) }}</option>
                    @endforeach
                  </select>
                  <div class="invalid-feedback">Seleccione Entrada o Salida.</div>
                </div>
                <small class="text-muted">O puede enviar el campo "tipo" como entrada/salida</small>
              </div>

              <div class="col-12">
                <label class="form-label">
                  Observación
                  <i class="fas fa-info-circle text-muted ml-1" data-toggle="tooltip" title="Opcional. Agregue una nota breve."></i>
                </label>
                <div class="input-group icon-input">
                  <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-comment-dots"></i></span>
                  </div>
                  <input type="text" name="observacion" value="{{ old('observacion') }}" class="form-control" placeholder="Escriba una observación (opcional)">
                </div>
              </div>

              <div class="col-12">
                <label class="form-label">
                  Fecha y hora (automática)
                  <i class="fas fa-info-circle text-muted ml-1" data-toggle="tooltip" title="Se captura automáticamente al momento de registrar."></i>
                </label>
                <div class="input-group icon-input">
                  <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-clock"></i></span>
                  </div>
                  <input type="text" id="marcado_en_display" class="form-control digital-clock" value="{{ now()->format('d/m/Y H:i:s') }}" readonly>
                </div>
                <input type="hidden" name="marcado_en" id="marcado_en" value="{{ now()->format('Y-m-d\TH:i:s') }}">
                <small class="text-muted">Se tomará la fecha y hora actuales al registrar.</small>
              </div>

              <div class="col-12">
                <button class="btn btn-primary btn-lg btn-block mt-2" id="btn-submit">
                  <span class="spinner-border spinner-border-sm mr-2 d-none" id="spinner-submit" role="status" aria-hidden="true"></span>
                  <i class="fas fa-check mr-1"></i> Registrar
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
  <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

  <script>
    (function() {
      function pad(n){ return String(n).padStart(2, '0'); }
      function toDateTimeLocalSeconds(d){
        return d.getFullYear() + '-' + pad(d.getMonth()+1) + '-' + pad(d.getDate())
               + 'T' + pad(d.getHours()) + ':' + pad(d.getMinutes()) + ':' + pad(d.getSeconds());
      }
      function toDisplay(d){
        // dd/mm/yyyy HH:mm:ss
        return pad(d.getDate()) + '/' + pad(d.getMonth()+1) + '/' + d.getFullYear()
               + ' ' + pad(d.getHours()) + ':' + pad(d.getMinutes()) + ':' + pad(d.getSeconds());
      }
      function updateDisplayNow(){
        var display = document.getElementById('marcado_en_display');
        if (display) display.value = toDisplay(new Date());
      }
      function setHiddenNow(){
        var hidden = document.getElementById('marcado_en');
        if (hidden) hidden.value = toDateTimeLocalSeconds(new Date());
      }

      // Inicializa y actualiza la hora visible cada segundo
      updateDisplayNow();
      setInterval(updateDisplayNow, 1000);

      // Establece el valor exacto a enviar y mejora UX del botón
      var form = document.getElementById('form-asistencia');
      if (form) form.addEventListener('submit', function(e) {
        // Validar que Tipo no esté en "Seleccionar…"
        var tipo = form.querySelector('select[name="asistencia_tipo_id"]');
        if (tipo && !tipo.value) {
          e.preventDefault();
          e.stopPropagation();
          // Marcar error visual
          tipo.classList.add('is-invalid');
          var fb = tipo.parentElement && tipo.parentElement.querySelector('.invalid-feedback');
          if (fb) fb.style.display = 'block';
          tipo.focus();
          return false;
        }

        setHiddenNow();
        var btn = document.getElementById('btn-submit');
        var spn = document.getElementById('spinner-submit');
        if (btn) btn.disabled = true;
        if (spn) spn.classList.remove('d-none');
      });

      // Quitar estado inválido al cambiar selección
      (function(){
        var tipo = document.querySelector('select[name="asistencia_tipo_id"]');
        if (!tipo) return;
        tipo.addEventListener('change', function(){
          if (tipo.value) {
            tipo.classList.remove('is-invalid');
            var fb = tipo.parentElement && tipo.parentElement.querySelector('.invalid-feedback');
            if (fb) fb.style.display = '';
          }
        });
      })();

      // Tooltips Bootstrap
      if (window.jQuery && typeof jQuery.fn.tooltip === 'function') {
        jQuery(function($){ $('[data-toggle="tooltip"]').tooltip(); });
      }
    })();
  </script>

  @stack('scripts')
  @yield('scripts')
</body>
</html>