<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>TOTES Asistencia Software</title>
	<link href="{{ asset('css/app.css') }}" rel="stylesheet">

</head>
<body class="bg-gradient-primary">

@extends('layouts.auth')

@section('title', 'Iniciar sesión')

@section('content')
<div class="container">
	<div class="row justify-content-center align-items-center" style="min-height:75vh;">
		<div class="col-xl-6 col-lg-7 col-md-9">
			<div class="card o-hidden border-0 shadow-lg my-5 card-login">
				<div class="card-body p-4">
					<div class="text-center mb-4">
					
						<h2 class="h5 text-gray-900 mb-1">TOTE Asistencia Software</h2>
						<p class="text-muted small mb-0">Inicia sesión para acceder al panel</p>
					</div>

					{{-- Mensajes --}}
					@if(session('error'))
						<div class="alert alert-danger">{{ session('error') }}</div>
					@endif
					@if(session('success'))
						<div class="alert alert-success">{{ session('success') }}</div>
					@endif
					@if ($errors->any())
						<div class="alert alert-danger">
							<ul class="mb-0">
								@foreach ($errors->all() as $err)
									<li>{{ $err }}</li>
								@endforeach
							</ul>
						</div>
					@endif

					<form method="POST" action="{{ route('login.post') }}" class="user">
						@csrf
						<div class="form-group input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text"><i class="fas fa-user"></i></span>
							</div>
							<input id="usuario" name="usuario" type="text"
								class="form-control form-control-user"
								placeholder="Usuario" value="{{ old('usuario') }}" required autofocus>
						</div>

						<div class="form-group input-group mb-3">
							<div class="input-group-prepend">
								<span class="input-group-text"><i class="fas fa-lock"></i></span>
							</div>
							<input id="password" name="password" type="password"
								class="form-control form-control-user"
								placeholder="Contraseña" required>
							<div class="input-group-append">
								<span class="input-group-text" style="cursor:pointer;" onclick="togglePassword()">
									<i class="fas fa-eye" id="togglePasswordIcon"></i>
								</span>
							</div>
						</div>


						<button type="submit" class="btn btn-primary btn-user btn-block">
							<i class="fas fa-sign-in-alt mr-2"></i> Entrar
						</button>
					</form>

					<hr>
				
				</div>
			</div>
			<div class="text-center small text-white">© {{ date('Y') }} TOTES ASISTENCIA </div>
		</div>
	</div>
</div>
@endsection
</body>
</html>
	</div>
</div>

<script src="{{ asset('js/app.js') }}"></script>
<script>
function togglePassword() {
	var pwd = document.getElementById('password');
	var icon = document.getElementById('togglePasswordIcon');
	if (pwd.type === 'password') {
		pwd.type = 'text';
		icon.classList.remove('fa-eye');
		icon.classList.add('fa-eye-slash');
	} else {
		pwd.type = 'password';
		icon.classList.remove('fa-eye-slash');
		icon.classList.add('fa-eye');
	}
}
</script>
</body>
</html>
