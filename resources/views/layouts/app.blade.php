<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sistema DITT</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('images/inicio/favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/inicio/logo.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/inicio/logo.png') }}">

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/inicio/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/inicio/favicon.png') }}">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Bootstrap 4 solo para paginación y componentes -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @livewireStyles
    @stack('styles')

    {{-- Alpine.js para interactividad en el frontend --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    @stack('scripts')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo logo-premium">
                <div class="logo-container">
                    <div class="logo-image-wrapper">
                        <img src="{{ asset('images/inicio/logo.png') }}"
                             alt="Logo DITT"
                             class="logo-image">
                        <div class="logo-indicator"></div>
                    </div>
                </div>
                <span class="logo-text">GESTIÓN DITT</span>
            </div>
        </div>

        <nav class="nav-menu">
            @auth
                @php
                    $userRole = Auth::user()->id_rol_usuario;
                    $allowedSections = [
                        1 => ['dashboard', 'personas', 'proyectos', 'innovacion', 'propiedad', 'transferencia', 'eventos', 'gestion-administrativa', 'vinculacion', 'evaluacion', 'indicadores', 'reportes'],
                        2 => ['dashboard', 'personas', 'proyectos', 'innovacion', 'transferencia', 'eventos', 'gestion-administrativa', 'vinculacion', 'evaluacion', 'indicadores', 'reportes'],
                        3 => ['personas', 'proyectos', 'indicadores'],
                        4 => ['dashboard', 'personas', 'proyectos'],
                    ];
                @endphp

                <!-- Dashboard -->
                @if (in_array('dashboard', $allowedSections[$userRole]))
                    <div class="nav-item">
                        <a href="{{ route('inicio') }}" class="nav-link {{ request()->routeIs('inicio') || request()->routeIs('dashboard') ? 'active' : '' }}">
                            <div class="nav-link-content">
                                <i class="fas fa-tachometer-alt nav-icon"></i>
                                Dashboard
                            </div>
                        </a>
                    </div>
                @endif

                <!-- Gestión de Personas -->
                @if (in_array('personas', $allowedSections[$userRole]))
                    <div class="nav-item has-submenu">
                        <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'usuarios-submenu')">
                            <div class="nav-link-content">
                                <i class="fas fa-users-cog nav-icon"></i>
                                Gestión de Personas
                            </div>
                            <i class="fas fa-chevron-down chevron"></i>
                        </a>
                        <div class="nav-submenu" id="usuarios-submenu">
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('usuarios-crear')">
                                <i class="fas fa-user-shield"></i>
                                Usuarios
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('usuarios-listar')">
                                <i class="fas fa-address-book"></i>
                                Personas
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('usuarios-permisos')">
                                <i class="fas fa-graduation-cap"></i>
                                Estudiantes
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('usuarios-docentes')">
                                <i class="fas fa-chalkboard-teacher"></i>
                                Docentes
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Gestión de Proyectos -->
                @if (in_array('proyectos', $allowedSections[$userRole]))
                    <div class="nav-item has-submenu">
                        <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'proyectos-submenu')">
                            <div class="nav-link-content">
                                <i class="fas fa-project-diagram nav-icon"></i>
                                Gestión de Proyectos
                            </div>
                            <i class="fas fa-chevron-down chevron"></i>
                        </a>
                        <div class="nav-submenu" id="proyectos-submenu">
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('proyectos-tabla')">
                                <i class="fas fa-cogs"></i>
                                Listado y Consultas
                            </a>
                            <a href="{{ route('proyectos.create') }}" class="submenu-item">
                                <i class="fas fa-plus-circle"></i>
                                Registro y Configuración
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="event.stopPropagation(); navegarA('equipos-tabla')">
                                <i class="fas fa-folder-open"></i>
                                Equipos y Participantes
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="event.stopPropagation(); navegarA('presupuestos-tabla')">
                                <i class="fas fa-cogs"></i>
                                Presupuesto y Recursos
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="event.stopPropagation(); navegarA('proyectos-tabla')">
                                <i class="fas fa-file-invoice-dollar"></i>
                                PRUEBA de Proyectos
                            </a>
                            <a href="{{ route('proyectos.listado') }}" class="submenu-item">
                                <i class="fas fa-file-invoice-dollar"></i>
                                Listado de Proyectos
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Innovación -->
                @if (in_array('innovacion', $allowedSections[$userRole]))
                    <div class="nav-item has-submenu">
                        <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'innovacion-submenu')">
                            <div class="nav-link-content">
                                <i class="fas fa-lightbulb nav-icon"></i>
                                Innovación
                            </div>
                            <i class="fas fa-chevron-down chevron"></i>
                        </a>
                        <div class="nav-submenu" id="innovacion-submenu">
                            <a href="{{ route('proyectos.innovacion') }}" class="submenu-item">
                                <i class="fas fa-rocket"></i>
                                Proyectos de Innovación
                            </a>
                            <a href="{{ route('proyectos.subvenciones') }}" class="submenu-item">
                                <i class="fas fa-seedling"></i>
                                Proyectos Subvencionados
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('concursos-postulaciones')">
                                <i class="fas fa-trophy"></i>
                                Cumplimiento de Proyectos
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('concursos-postulaciones')">
                                <i class="fas fa-trophy"></i>
                                Informes de Proyecto
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('eventos-innovacion')">
                                <i class="fas fa-calendar-alt"></i>
                                Semilleros de Innovación
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('proyectos-ihub')">
                                <i class="fas fa-flask"></i>
                                Proyectos iHub
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('ihub-asesorias')">
                                <i class="fas fa-user-tie"></i>
                                iHub Asesorías
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Propiedad Intelectual -->
                @if (in_array('propiedad', $allowedSections[$userRole]))
                    <div class="nav-item has-submenu">
                        <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'propiedad-submenu')">
                            <div class="nav-link-content">
                                <i class="fas fa-copyright nav-icon"></i>
                                Propiedad Intelectual
                            </div>
                            <i class="fas fa-chevron-down chevron"></i>
                        </a>
                        <div class="nav-submenu" id="propiedad-submenu">
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('registros-indecopi')">
                                <i class="fas fa-stamp"></i>
                                Solicitudes y Registro de Patentes
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('solicitudes-patentes')">
                                <i class="fas fa-file-signature"></i>
                                Seguimiento de Pagos INDECOPI
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('solicitudes-patentes')">
                                <i class="fas fa-file-signature"></i>
                                Seguimiento y Acciones
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('alertas-vencimientos')">
                                <i class="fas fa-exclamation-triangle"></i>
                                Alertas y Vencimientos
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Transferencia -->
                @if (in_array('transferencia', $allowedSections[$userRole]))
                    <div class="nav-item has-submenu">
                        <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'transferencia-submenu')">
                            <div class="nav-link-content">
                                <i class="fas fa-exchange-alt nav-icon"></i>
                                Transferencia
                            </div>
                            <i class="fas fa-chevron-down chevron"></i>
                        </a>
                        <div class="nav-submenu" id="transferencia-submenu">
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('transferencia-tecnologica')">
                                <i class="fas fa-share-alt"></i>
                                Transferencia Tecnológica
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('spin-offs')">
                                <i class="fas fa-industry"></i>
                                Spin-offs
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('nivel-trl')">
                                <i class="fas fa-chart-line"></i>
                                Nivel TRL
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Gestión de Eventos -->
                @if (in_array('eventos', $allowedSections[$userRole]))
                    <div class="nav-item has-submenu">
                        <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'eventos-submenu')">
                            <div class="nav-link-content">
                                <i class="fas fa-handshake nav-icon"></i>
                                Gestión de Eventos
                            </div>
                            <i class="fas fa-chevron-down chevron"></i>
                        </a>
                        <div class="nav-submenu" id="eventos-submenu">
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('eventos')">
                                <i class="fas fa-university"></i>
                                Eventos
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('proyectos-eventos')">
                                <i class="fas fa-file-contract"></i>
                                Proyectos Eventos
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('participantes-eventos')">
                                <i class="fas fa-users"></i>
                                Participantes
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Gestión Administrativa -->
                @if (in_array('gestion-administrativa', $allowedSections[$userRole]))
                    <div class="nav-item has-submenu">
                        <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'gestion-administrativa-submenu')">
                            <div class="nav-link-content">
                                <i class="fas fa-cogs nav-icon"></i>
                                Gestión Administrativa
                            </div>
                            <i class="fas fa-chevron-down chevron"></i>
                        </a>
                        <div class="nav-submenu" id="gestion-administrativa-submenu">
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('gestiones-administrativas')">
                                <i class="fas fa-university"></i>
                                Gestiones Administrativas
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('oficinas')">
                                <i class="fas fa-building"></i>
                                Oficinas
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('unidades-academicas')">
                                <i class="fas fa-graduation-cap"></i>
                                Unidades Académicas
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Vinculación y Colaboraciones -->
                @if (in_array('vinculacion', $allowedSections[$userRole]))
                    <div class="nav-item has-submenu">
                        <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'vinculacion-submenu')">
                            <div class="nav-link-content">
                                <i class="fas fa-handshake nav-icon"></i>
                                Seguimiento, Vinculación y Colaboraciones
                            </div>
                            <i class="fas fa-chevron-down chevron"></i>
                        </a>
                        <div class="nav-submenu" id="vinculacion-submenu">
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('instituciones')">
                                <i class="fas fa-university"></i>
                                Instituciones
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('convenios')">
                                <i class="fas fa-file-contract"></i>
                                Convenios
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('colaboraciones')">
                                <i class="fas fa-users"></i>
                                Colaboraciones
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Gestión de Evaluación -->
                @if (in_array('evaluacion', $allowedSections[$userRole]))
                    <div class="nav-item has-submenu">
                        <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'evaluacion-submenu')">
                            <div class="nav-link-content">
                                <i class="fas fa-clipboard-check nav-icon"></i>
                                Concursos y Evaluación
                            </div>
                            <i class="fas fa-chevron-down chevron"></i>
                        </a>
                        <div class="nav-submenu" id="evaluacion-submenu">
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('crear-evaluacion')">
                                <i class="fas fa-clipboard-list"></i>
                                Crear Evaluación
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('ver-resultados')">
                                <i class="fas fa-chart-pie"></i>
                                Ver Resultados
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('criterios-evaluacion')">
                                <i class="fas fa-poll"></i>
                                Criterios de Evaluación
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Indicadores y KPIs -->
                @if (in_array('indicadores', $allowedSections[$userRole]))
                    <div class="nav-item has-submenu">
                        <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'indicadores-submenu')">
                            <div class="nav-link-content">
                                <i class="fas fa-chart-bar nav-icon"></i>
                                Indicadores y KPIs
                            </div>
                            <i class="fas fa-chevron-down chevron"></i>
                        </a>
                        <div class="nav-submenu" id="indicadores-submenu">
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('crear-indicadores')">
                                <i class="fas fa-plus-square"></i>
                                Crear Indicadores
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('metas-anuales')">
                                <i class="fas fa-bullseye"></i>
                                Metas Anuales
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('frecuencia-medicion')">
                                <i class="fas fa-clock"></i>
                                Frecuencia de Medición
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('cumplimiento-metas')">
                                <i class="fas fa-percentage"></i>
                                Cumplimiento de Metas
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Reportes y Analytics -->
                @if (in_array('reportes', $allowedSections[$userRole]))
                    <div class="nav-item">
                        <a href="{{ route('reportes.analytics') }}" class="nav-link">
                            <div class="nav-link-content">
                                <i class="fas fa-chart-area nav-icon"></i>
                                Reportes y Analytics
                            </div>
                        </a>
                    </div>
                @endif
            @endauth
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <header class="header">
            <!-- Botón del Menú Hamburguesa -->
            <div class="hamburger-menu" id="hamburgerBtn">
                <i class="fas fa-bars"></i>
            </div>

            <!-- USER MENU EN LA ESQUINA SUPERIOR DERECHA -->
            <div class="user-menu-container" style="margin-left: auto;">
                <button class="user-menu" onclick="toggleUserMenu()">
                    <div class="user-avatar">
                        {{ Auth::check() ? strtoupper(substr(Auth::user()->username, 0, 2)) : 'U' }}
                    </div>
                    <div class="user-info">
                        <div class="user-name">{{ Auth::check() ? Auth::user()->username : 'Usuario' }}</div>
                        <div class="user-role">Activo</div>
                    </div>
                    <i class="fas fa-chevron-down"></i>
                </button>

                <!-- DROPDOWN -->
                <div class="user-dropdown" id="userDropdown">
                    <div class="dropdown-content">
                        <a href="javascript:void(0)" class="dropdown-item">
                            <i class="fas fa-user"></i>
                            Perfil
                        </a>
                        <a href="javascript:void(0)" class="dropdown-item">
                            <i class="fas fa-cog"></i>
                            Configuración
                        </a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                            @csrf
                            <button type="submit" class="dropdown-item logout">
                                <i class="fas fa-sign-out-alt"></i>
                                Cerrar Sesión
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content -->
        <div class="content" id="main-content">
            @yield('content')
        </div>
    </div>

    <!-- Modal Global -->
    <div class="modal" id="globalModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Modal</h3>
                <button class="modal-close" onclick="cerrarModal()">×</button>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- Contenido dinámico -->
            </div>
        </div>
    </div>

    <script>
        // Variables globales
        let currentSection = 'dashboard';
        let wizardProyectoId = null;

        // Toggle Menú Hamburguesa
        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const sidebar = document.getElementById('sidebar');

        hamburgerBtn.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });

        // Cerrar sidebar al hacer clic fuera
        document.addEventListener('click', (event) => {
            if (!sidebar.contains(event.target) && !hamburgerBtn.contains(event.target)) {
                sidebar.classList.remove('open');
            }
        });

        // TOGGLE USER MENU
        function toggleUserMenu() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('show');
        }

        // CERRAR DROPDOWN AL HACER CLIC FUERA
        document.addEventListener('click', function(event) {
            const userMenuContainer = event.target.closest('.user-menu-container');
            const dropdown = document.getElementById('userDropdown');

            if (!userMenuContainer) {
                dropdown.classList.remove('show');
            }
        });

        // 🚀 TOGGLE SUBMENU INDEPENDIENTE
        function toggleSubmenu(event, submenuId) {
            event.preventDefault();

            const submenu = document.getElementById(submenuId);
            const chevron = event.currentTarget.querySelector('.chevron');
            const navLink = event.currentTarget;

            // Cerrar otros submenus abiertos
            document.querySelectorAll('.nav-submenu.open').forEach(otherSubmenu => {
                if (otherSubmenu.id !== submenuId) {
                    otherSubmenu.classList.remove('open');
                }
            });

            // Rotar otros chevrons
            document.querySelectorAll('.nav-link .chevron.rotated').forEach(otherChevron => {
                if (otherChevron !== chevron) {
                    otherChevron.classList.remove('rotated');
                }
            });

            // Remover clase active de otros nav-links
            document.querySelectorAll('.nav-link.active').forEach(otherLink => {
                if (otherLink !== navLink && !otherLink.getAttribute('href').includes('dashboard')) {
                    otherLink.classList.remove('active');
                }
            });

            // Toggle del submenu actual
            submenu.classList.toggle('open');
            chevron.classList.toggle('rotated');
            navLink.classList.toggle('active');

            // Actualizar sección actual
            currentSection = submenuId.replace('-submenu', '');
        }

        // 🚀 NAVEGACIÓN HACIA DIFERENTES SECCIONES
        function navegarA(seccion) {
            console.log('Navegando a:', seccion);

            // Simular carga de contenido
            document.getElementById('main-content').innerHTML = `
                <div class="loading">
                    <i class="fas fa-spinner"></i>
                    <p>Cargando ${seccion}...</p>
                </div>
            `;

            // 🚀 CARGAR ESPECÍFICO PARA PROYECTOS DE INNOVACIÓN
            if (seccion === 'proyectos-tabla') {
                fetch('/proyectos-tabla')
                    .then(response => {
                        console.log('Respuesta del servidor para proyectos-tabla:', response.status);
                        if (!response.ok) {
                            throw new Error('Error ' + response.status + ': ' + response.statusText);
                        }
                        return response.text();
                    })
                    .then(html => {
                        console.log('Componente proyectos-innovacion cargado exitosamente');
                        document.getElementById('main-content').innerHTML = html;
                    })
                    .catch(error => {
                        console.error('Error cargando proyectos-innovacion:', error);
                        document.getElementById('main-content').innerHTML = `
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-exclamation-triangle" style="color: #e53e3e;"></i>
                                        Error al cargar Proyectos de Innovación
                                    </h3>
                                </div>
                                <div class="card-body" style="padding: 40px; text-align: center;">
                                    <div style="background: #fed7d7; border-radius: 12px; padding: 30px; margin: 20px 0;">
                                        <i class="fas fa-exclamation-triangle" style="font-size: 48px; color: #e53e3e; margin-bottom: 20px;"></i>
                                        <h4 style="color: #742a2a; margin-bottom: 10px;">No se pudo cargar la tabla de Proyectos de Innovación</h4>
                                        <p style="color: #742a2a; margin-bottom: 20px;">
                                            <strong>Error:</strong> ${error.message}
                                            <br><br>
                                            <strong>Verifica que tengas:</strong>
                                            <br>
                                            ✅ La ruta en web.php: <code>/proyectos-innovacion-content</code>
                                            <br>
                                            ✅ El componente Livewire: <code>php artisan make:livewire ProyectosInnovacion</code>
                                            <br>
                                            ✅ La vista: <code>proyectos-innovacion-page.blade.php</code>
                                        </p>
                                        <button class="btn btn-primary" onclick="navegarA('proyectos-innovacion')">
                                            <i class="fas fa-redo"></i>
                                            Reintentar Carga
                                        </button>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
            } else if (seccion === 'proyectos-tabla') {
                // Cargar el componente proyectos-tabla.blade.php
                fetch('/proyectos-tabla')
                    .then(response => {
                        console.log('Respuesta del servidor para proyectos-tabla:', response.status);
                        if (!response.ok) {
                            throw new Error('Error ' + response.status + ': ' + response.statusText);
                        }
                        return response.text();
                    })
                    .then(html => {
                        console.log('Componente proyectos-tabla.blade.php cargado exitosamente');
                        document.getElementById('main-content').innerHTML = html;
                    })
                    .catch(error => {
                        console.error('Error cargando proyectos-tabla:', error);
                        document.getElementById('main-content').innerHTML = `
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-exclamation-triangle" style="color: #e53e3e;"></i>
                                        Error al cargar proyectos-tabla.blade.php
                                    </h3>
                                </div>
                                <div class="card-body" style="padding: 40px; text-align: center;">
                                    <div style="background: #fed7d7; border-radius: 12px; padding: 30px; margin: 20px 0;">
                                        <i class="fas fa-exclamation-triangle" style="font-size: 48px; color: #e53e3e; margin-bottom: 20px;"></i>
                                        <h4 style="color: #742a2a; margin-bottom: 10px;">No se pudo cargar proyectos-tabla.blade.php</h4>
                                        <p style="color: #742a2a; margin-bottom: 20px;">
                                            <strong>Error:</strong> ${error.message}
                                            <br><br>
                                            <strong>Verifica que tengas esta ruta en web.php:</strong>
                                            <br>
                                            <code style="background: #f7fafc; padding: 4px 8px; border-radius: 4px; color: #2d3748;">
                                                Route::get('/proyectos-content', function () { return view('components.proyectos-tabla'); });
                                            </code>
                                        </p>
                                        <button class="btn btn-primary" onclick="navegarA('proyectos-tabla')">
                                            <i class="fas fa-redo"></i>
                                            Reintentar Carga
                                        </button>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
            } else if (seccion === 'presupuestos-tabla') {
                // Cargar el componente presupuestos-tabla.blade.php
                fetch('/presupuestos-tabla')
                    .then(response => {
                        console.log('Respuesta del servidor para presupuestos-tabla:', response.status);
                        if (!response.ok) {
                            throw new Error('Error ' + response.status + ': ' + response.statusText);
                        }
                        return response.text();
                    })
                    .then(html => {
                        console.log('Componente presupuestos-tabla.blade.php cargado exitosamente');
                        document.getElementById('main-content').innerHTML = html;
                    })
                    .catch(error => {
                        console.error('Error cargando presupuestos-tabla:', error);
                        document.getElementById('main-content').innerHTML = `
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-exclamation-triangle" style="color: #e53e3e;"></i>
                                        Error al cargar presupuestos-tabla.blade.php
                                    </h3>
                                </div>
                                <div class="card-body" style="padding: 40px; text-align: center;">
                                    <div style="background: #fed7d7; border-radius: 12px; padding: 30px; margin: 20px 0;">
                                        <i class="fas fa-exclamation-triangle" style="font-size: 48px; color: #e53e3e; margin-bottom: 20px;"></i>
                                        <h4 style="color: #742a2a; margin-bottom: 10px;">No se pudo cargar presupuestos-tabla.blade.php</h4>
                                        <p style="color: #742a2a; margin-bottom: 20px;">
                                            <strong>Error:</strong> ${error.message}
                                            <br><br>
                                            <strong>Verifica que tengas esta ruta en web.php:</strong>
                                            <br>
                                            <code style="background: #f7fafc; padding: 4px 8px; border-radius: 4px; color: #2d3748;">
                                                Route::get('/presupuestos-tabla', function () { $proyectos = \App\Models\Proyecto::all(); return view('components.presupuestos-tabla', compact('proyectos'))->render(); });
                                            </code>
                                        </p>
                                        <button class="btn btn-primary" onclick="navegarA('presupuestos-tabla')">
                                            <i class="fas fa-redo"></i>
                                            Reintentar Carga
                                        </button>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
            } else if (seccion === 'equipos-tabla') {
                // Cargar el componente equipos-tabla.blade.php
                fetch('/equipos-tabla')
                    .then(response => {
                        console.log('Respuesta del servidor para equipos-tabla:', response.status);
                        if (!response.ok) {
                            throw new Error('Error ' + response.status + ': ' + response.statusText);
                        }
                        return response.text();
                    })
                    .then(html => {
                        console.log('Componente equipos-tabla.blade.php cargado exitosamente');
                        document.getElementById('main-content').innerHTML = html;
                    })
                    .catch(error => {
                        console.error('Error cargando equipos-tabla:', error);
                        document.getElementById('main-content').innerHTML = `
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-exclamation-triangle" style="color: #e53e3e;"></i>
                                        Error al cargar equipos-tabla.blade.php
                                    </h3>
                                </div>
                                <div class="card-body" style="padding: 40px; text-align: center;">
                                    <div style="background: #fed7d7; border-radius: 12px; padding: 30px; margin: 20px 0;">
                                        <i class="fas fa-exclamation-triangle" style="font-size: 48px; color: #e53e3e; margin-bottom: 20px;"></i>
                                        <h4 style="color: #742a2a; margin-bottom: 10px;">No se pudo cargar equipos-tabla.blade.php</h4>
                                        <p style="color: #742a2a; margin-bottom: 20px;">
                                            <strong>Error:</strong> ${error.message}
                                            <br><br>
                                            <strong>Verifica que tengas esta ruta en web.php:</strong>
                                            <br>
                                            <code style="background: #f7fafc; padding: 4px 8px; border-radius: 4px; color: #2d3748;">
                                                Route::get('/equipos-tabla', function () { $proyectos = \App\Models\Proyecto::with('integrantes')->get(); return view('components.equipos-tabla', compact('proyectos'))->render(); });
                                            </code>
                                        </p>
                                        <button class="btn btn-primary" onclick="navegarA('equipos-tabla')">
                                            <i class="fas fa-redo"></i>
                                            Reintentar Carga
                                        </button>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
            } else {
                // Para otras secciones, mostrar página temporal
                setTimeout(() => {
                    document.getElementById('main-content').innerHTML = `
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-cog" style="color: #3182ce;"></i>
                                    ${seccion.charAt(0).toUpperCase() + seccion.slice(1)}
                                </h3>
                            </div>
                            <div class="card-body" style="padding: 40px; text-align: center;">
                                <div style="background: linear-gradient(135deg, #edf2f7, #f7fafc); border-radius: 12px; padding: 30px; margin: 20px 0;">
                                    <i class="fas fa-tools" style="font-size: 48px; color: #3182ce; margin-bottom: 20px;"></i>
                                    <h4 style="color: #2d3748; margin-bottom: 10px;">Sección en Desarrollo</h4>
                                    <p style="color: #718096; margin-bottom: 20px;">
                                        Esta funcionalidad está siendo desarrollada.
                                        <br>La sección <strong>"${seccion.charAt(0).toUpperCase() + seccion.slice(1)}"</strong> estará disponible próximamente.
                                    </p>
                                    <button class="btn btn-primary" onclick="navegarA('proyectos-innovacion')">
                                        <i class="fas fa-lightbulb"></i>
                                        Ir a Proyectos de Innovación
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                }, 1000);
            }

            currentSection = seccion;
        }

        // Modal functions
        function abrirModal(titulo, contenido) {
            document.getElementById('modalTitle').textContent = titulo;
            document.getElementById('modalBody').innerHTML = contenido;
            document.getElementById('globalModal').classList.add('active');
        }

        function cerrarModal() {
            document.getElementById('globalModal').classList.remove('active');
        }

        // Cerrar modal al hacer clic fuera
        document.getElementById('globalModal').addEventListener('click', function(e) {
            if (e.target === this) {
                cerrarModal();
            }
        });

        // Debug al cargar página
        document.addEventListener('DOMContentLoaded', function() {
            console.log('✅ Sistema DITT cargado correctamente - Layout limpio');
        });
    </script>
    <script src="{{ asset('js/persona-form-utils.js') }}"></script>
    <script>
        // Función global reutilizable para autocompletar persona por DNI
        function autoCompletarPersonaPorDNI(dniInputId, nombreInputId, estadoId) {
            const dniInput = document.getElementById(dniInputId);
            const nombreInput = document.getElementById(nombreInputId);
            const estado = document.getElementById(estadoId);
            if (!dniInput || !nombreInput || !estado) {
                console.warn('[DNI-AUTO] No se encontraron los campos para IDs:', dniInputId, nombreInputId, estadoId);
                return;
            }
            console.log('[DNI-AUTO] Listener adjuntado a', dniInputId);
            dniInput.addEventListener('input', function() {
                console.log('[DNI-AUTO] Input cambiado:', dniInput.value);
                const dni = dniInput.value.trim();
                if (dni.length === 8 && /^\d{8}$/.test(dni)) {
                    console.log('[DNI-AUTO] Lanzando fetch a /api/persona/' + dni);
                    estado.textContent = 'Buscando...';
                    fetch(`/api/persona/${dni}`)
                        .then(r => r.ok ? r.json() : null)
                        .then(data => {
                            if (data && data.nombre) {
                                nombreInput.value = data.nombre;
                                nombreInput.readOnly = true;
                                estado.textContent = 'Persona encontrada';
                                estado.className = 'form-text text-success';
                            } else {
                                nombreInput.value = '';
                                nombreInput.readOnly = false;
                                estado.textContent = 'DNI no encontrado, ingrese nombre manualmente';
                                estado.className = 'form-text text-warning';
                            }
                        })
                        .catch(() => {
                            estado.textContent = 'Error consultando DNI';
                            estado.className = 'form-text text-danger';
                            nombreInput.value = '';
                            nombreInput.readOnly = false;
                        });
                } else {
                    nombreInput.value = '';
                    nombreInput.readOnly = true;
                    estado.textContent = '';
                }
            });
        }
        // Inicialización dinámica para Asesor en Proyecto
        function inicializarDniAsesorWizard() {
            autoCompletarPersonaPorDNI('dni_asesor_proyecto', 'nombre_asesor_proyecto', 'estado_dni_asesor_proyecto');
        }
        // Llama a inicializarDniAsesorWizard() cada vez que muestres el paso Proyecto en el wizard (por ejemplo, en wizardMostrarPaso('proyecto'));
        // Ejemplo:
        // if (paso === 'proyecto') inicializarDniAsesorWizard();
    </script>
    @livewireScripts
    <script>
        function verProyecto(id) {
            const detalles = `
                <div style="padding: 20px;">
                    <div class="loading">
                        <i class="fas fa-spinner"></i>
                        <p>Cargando detalles del proyecto...</p>
                    </div>
                </div>
            `;
            abrirModal('Detalles del Proyecto', detalles);
            setTimeout(() => {
                document.getElementById('modalBody').innerHTML = `
                    <div style="padding: 20px;">
                        <h4 style="color: #2d3748; margin-bottom: 16px;">Información del Proyecto</h4>
                        <div style="display: grid; gap: 12px;">
                            <div><strong>Código:</strong> PROJ-000${id}</div>
                            <div><strong>Estado:</strong> <span class="status-badge status-active"><i class="fas fa-check"></i> Activo</span></div>
                            <div><strong>Fecha de registro:</strong> ${new Date().toLocaleDateString()}</div>
                        </div>
                        <div style="margin-top: 24px; padding-top: 20px; border-top: 1px solid #e2e8f0; text-align: right;">
                            <button onclick="cerrarModal()" class="btn btn-primary">Cerrar</button>
                        </div>
                    </div>
                `;
            }, 1500);
        }
    </script>
</body>
</html>
