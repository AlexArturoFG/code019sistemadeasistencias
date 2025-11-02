<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin.dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
              <i class="fas fa-calendar-check"></i>
        </div>
        <div class="sidebar-brand-text mx-3">TOTE Asistencia</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">


   
    
        <li class="nav-item">
            <a class="nav-link" href="{{ route('usuario.index')}}">
                <i class="fas fa-users"></i>
                <span>Usuarios</span>
            </a>
        </li>

   
          <li class="nav-item">
           
            <a class="nav-link" href="{{ route('empleado.index')}}">
                <i class="fas fa-user"></i>
                <span>Empleados</span>
            </a>
        </li>


        <!-- Menú desplegable Parte superior -->
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTopMenu3"
                aria-expanded="true" aria-controls="collapseTopMenu3">
                <i class="fas fa-chart-bar"></i>
                <span>Reportes</span>
            </a>
            <div id="collapseTopMenu3" class="collapse" aria-labelledby="headingTopMenu3" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                  
                    <a class="collapse-item" href="{{ route('admin.reportes.asistencias') }}">Reportes e Impresiones</a>
                </div>
            </div>
        </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Botón de colapsar -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>