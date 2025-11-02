<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

    <!-- Botón de menú responsive -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>


    <!-- Usuario -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                    {{ $usuario_nombre ?? session('usuario_nombre', 'Usuario') }}
                   
                </span>
                <img class="img-profile rounded-circle" src="{{ asset('img/undraw_profile.svg') }}">
            </a>

            <!-- Dropdown -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">
                <form action="{{ route('logout') }}" method="POST" class="m-0" id="logoutForm">
                    @csrf
                    <button type="submit" class="dropdown-item btn btn-link text-left p-0" id="logoutBtn">
                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </li>
    </ul>
</nav>

<!-- Script único de sincronización de logout entre pestañas -->
<script>
    (function () {
        var logoutForm = document.getElementById('logoutForm');
        if (logoutForm) {
            logoutForm.addEventListener('submit', function () {
                // marca logout en localStorage para sincronizar otras pestañas
                localStorage.setItem('logout-event', Date.now());
            });
        }

        window.addEventListener('storage', function (event) {
            if (event.key === 'logout-event') {
                window.location.href = "{{ route('login') }}";
            }
        });
    })();
</script>
               
<script>
    // Sincroniza logout en todas las pestañas usando localStorage
    document.getElementById('logoutForm').addEventListener('submit', function() {
        localStorage.setItem('logout-event', Date.now());
    });

    window.addEventListener('storage', function(event) {
        if (event.key === 'logout-event') {
            window.location.href = "{{ route('login') }}";
        }
    });
</script>
