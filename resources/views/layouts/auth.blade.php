<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>@yield('title','Iniciar sesión') Rueda Asistencia</title>

	<link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
	<link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
	<link href="{{ asset('css/app.css') }}" rel="stylesheet">
	@stack('styles')
	<style>
		/* pequeños ajustes para auth */
		.bg-auth { background: linear-gradient(180deg,#4e73df 10%, #224abe 100%); min-height:100vh; display:flex; align-items:center; }
		.form-control-user { border-radius: 10rem; padding:.75rem 1.25rem; }
		.btn-user { border-radius: 10rem; padding:.75rem 1.25rem; font-weight:700; }
	</style>
</head>
<body class="bg-auth">

	@yield('content')

	<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
	<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
	<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
	<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
	<script src="{{ asset('js/app.js') }}"></script>
	@stack('scripts')
</body>
</html>
