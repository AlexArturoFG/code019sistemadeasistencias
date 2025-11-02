{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h1 class="h3 mb-2 text-gray-800"><i class="fas fa-calendar-check mr-2"></i> Bienvenido al Panel de Administración</h1>
                <p class="lead text-muted">Gestiona usuarios, trabajadores y reportes del sistema de registro de asistencia de manera eficiente y segura.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow h-100 py-2">
                    <div class="card-body text-center">
                        <i class="fas fa-users fa-2x text-primary mb-2"></i>
                        <h5 class="card-title">Usuarios</h5>
                        <p class="card-text">Administra los usuarios del sistema, asigna roles y gestiona permisos.</p>
                        <a href="{{ route('usuario.index') }}" class="btn btn-outline-primary btn-sm">Ver usuarios</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow h-100 py-2">
                    <div class="card-body text-center">
                        <i class="fas fa-user-tie fa-2x text-success mb-2"></i>
                        <h5 class="card-title">Empleados</h5>
                        <p class="card-text">Consulta y gestiona la información de los Empleados registrados.</p>
                        <a href="{{ route('empleado.index') }}" class="btn btn-outline-success btn-sm">Ver trabajadores</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow h-100 py-2">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-bar fa-2x text-info mb-2"></i>
                        <h5 class="card-title">Reportes</h5>
                        <p class="card-text">Genera reportes e impresiones sobre la asistencia y actividades.</p>
                        <a href="{{ route('admin.reportes.asistencias') }}"class="btn btn-outline-info btn-sm">Ver reportes</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
