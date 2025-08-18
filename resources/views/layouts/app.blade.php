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

    <!-- Tipografías modernas -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons (para los íconos bi bi-...) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ditt-modules.css') }}">
    <style>
        .subnav-sticky {
            position: sticky;
            top: 80px;
            z-index: 10;
            background: #fff;
            padding: 8px 0;
            border-bottom: 1px solid #e5e7eb
        }

        .subnav-sticky .nav-link {
            border-radius: 999px
        }

        .subnav-sticky .nav-link.active {
            background: #2563eb;
            color: #fff
        }

        html {
            scroll-behavior: smooth
        }
    </style>

    @livewireStyles
    @stack('styles')


</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo logo-premium">
                <div class="logo-container">
                    <div class="logo-image-wrapper">
                        <img src="{{ asset('images/inicio/logo.png') }}" alt="Logo DITT" class="logo-image">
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
                    $username = strtolower((string) (Auth::user()->username ?? ''));
                    $isAdminOrSuper = in_array((int) $userRole, [1, 5], true) || in_array($username, ['ober', 'ever'], true);
                    $allowedSections = [
                        1 => ['dashboard', 'personas', 'proyectos', 'innovacion', 'propiedad', 'transferencia', 'eventos', 'gestion-administrativa', 'vinculacion', 'evaluacion', 'indicadores', 'reportes'],
                        2 => ['dashboard', 'personas', 'proyectos', 'innovacion', 'transferencia', 'eventos', 'gestion-administrativa', 'vinculacion', 'evaluacion', 'indicadores', 'reportes'],
                        3 => ['personas', 'proyectos', 'indicadores'],
                        4 => ['dashboard', 'personas', 'proyectos'],
                        5 => ['dashboard', 'personas', 'proyectos', 'innovacion', 'propiedad', 'transferencia', 'eventos', 'gestion-administrativa', 'vinculacion', 'evaluacion', 'indicadores', 'reportes'],
                    ];
                @endphp

                <!-- Dashboard -->
                @if (in_array('dashboard', $allowedSections[$userRole] ?? []))
                    <div class="nav-item">
                        <a href="{{ route('dashboard.gerencial') }}" class="submenu-item">
                            <div class="nav-link-content">
                                <i class="fas fa-tachometer-alt nav-icon"></i>
                                Dashboard
                            </div>
                        </a>
                    </div>
                @endif

                <!-- Gestión de Personas -->
                @php $isSuperadmin = auth()->check() && ((Auth::user()->id_rol_usuario == 5) || in_array(strtolower((string) (Auth::user()->username ?? '')), ['ober', 'ever'], true)); @endphp
                @if (auth()->check() && ($isAdminOrSuper || Gate::allows('menu.personas')))
                    <div class="nav-item has-submenu">
                        <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'usuarios-submenu')">
                            <div class="nav-link-content">
                                <i class="fas fa-users-cog nav-icon"></i>
                                Gestión de Personas
                            </div>
                            <i class="fas fa-chevron-down chevron"></i>
                        </a>
                        <div class="nav-submenu" id="usuarios-submenu">
                            @if ($isSuperadmin || Gate::allows('admin.user_management'))
                                <a href="{{ route('usuarios.listado') }}" class="submenu-item">
                                    <i class="fas fa-user-shield"></i>
                                    Gestión de Usuarios
                                </a>
                            @endif
                            <a href="{{ route('personas.listado') }}" class="submenu-item">
                                <i class="fas fa-users"></i>
                                Listado de Personas
                            </a>
                            {{-- <a href="{{ route('personas.estudiantes') }}" class="submenu-item">
                                <i class="fas fa-user-graduate"></i>
                                Estudiantes
                            </a>
                            <a href="{{ route('personas.docentes') }}" class="submenu-item">
                                <i class="fas fa-chalkboard-teacher"></i>
                                Docentes
                            </a>
                            <a href="{{ route('personas.administrativos') }}" class="submenu-item">
                                <i class="fas fa-id-card"></i>
                                Administrativos
                            </a> --}}
                        </div>
                    </div>
                @endif

                <!-- Gestión de Proyectos -->
                @if (auth()->check() && ($isAdminOrSuper || Gate::allows('menu.proyectos')))
                    <div class="nav-item has-submenu">
                        <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'proyectos-submenu')">
                            <div class="nav-link-content">
                                <i class="fas fa-project-diagram nav-icon"></i>
                                Gestión de Proyectos
                            </div>
                            <i class="fas fa-chevron-down chevron"></i>
                        </a>
                        <div class="nav-submenu" id="proyectos-submenu">
                            <a href="{{ route('proyectos.listado') }}" class="submenu-item">
                                <i class="fas fa-file-invoice-dollar"></i>
                                Listado de Proyectos
                            </a>
                            <a href="{{ route('proyecto.registro') }}" class="submenu-item">
                                <i class="fas fa-plus-circle"></i>
                                Registro Externo de Proyectos
                            </a>
                            <!--                            <a href="{{ route('equipos.listado') }}" class="submenu-item">
                                                            <i class="fas fa-folder-open"></i>
                                                            Equipos y Participantes
                                                        </a>
                             Navegación diferida comentada por linter JS -->
                            <!-- <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('{{ route('transferencia.tecnologica.index') }}')">
                                                            <i class="fas fa-share-alt"></i>
                                                            Presupuesto y Recursos
                                                        </a> -->

                        </div>
                    </div>
                @endif

                <!-- Semilleros (módulo independiente) -->
                <div class="nav-item">
                    <a href="{{ route('proyectos.semilleros') }}"
                        class="nav-link {{ request()->routeIs('proyectos.semilleros') ? 'active' : '' }}">
                        <div class="nav-link-content">
                            <i class="fas fa-users nav-icon"></i>
                            Semilleros
                        </div>
                    </a>
                </div>

                <!-- Formación (transversal) -->
                <div class="nav-item has-submenu">
                    <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'formacion-submenu')">
                        <div class="nav-link-content">
                            <i class="fas fa-graduation-cap nav-icon"></i>
                            Formación
                        </div>
                        <i class="fas fa-chevron-down chevron"></i>
                    </a>
                    <div class="nav-submenu" id="formacion-submenu">
                        <a href="{{ route('proyectos.cursos') }}" class="submenu-item">
                            <i class="fas fa-mortar-board"></i>
                            Cursos
                        </a>
                        <a href="{{ route('proyectos.actividades') }}" class="submenu-item">
                            <i class="fas fa-chalkboard-teacher"></i>
                            Actividades
                        </a>
                    </div>
                </div>

                <!-- Innovación (sin semilleros/formación) -->
                @if (auth()->check() && ($isAdminOrSuper || Gate::allows('menu.innovacion')))
                    <div class="nav-item has-submenu">
                        <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'innovacion-submenu')">
                            <div class="nav-link-content">
                                <i class="fas fa-lightbulb nav-icon"></i>
                                Innovación
                            </div>
                            <i class="fas fa-chevron-down chevron"></i>
                        </a>
                        <div class="nav-submenu" id="innovacion-submenu">
                            <!--<a href="{{ route('proyectos.innovacion') }}" class="submenu-item">
                                <i class="fas fa-rocket"></i>
                                Proyectos de Innovación
                            </a>-->
                            <a href="{{ route('proyectos.subvenciones') }}" class="submenu-item">
                                <i class="fas fa-seedling"></i>
                                Proyectos Subvencionados
                            </a>
                            <a href="{{ route('proyectos.cumplimiento') }}" class="submenu-item">
                                <i class="fas fa-trophy"></i>
                                Cumplimiento de Proyectos
                            </a>
                            <a href="{{ route('proyectos.informes') }}" class="submenu-item">
                                <i class="fas fa-trophy"></i>
                                Informes de Proyecto
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('proyectos-ihub')">
                                <i class="fas fa-flask"></i>
                                Bitácora de proyectos - iHUB
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('ihub-asesorias')">
                                <i class="fas fa-user-tie"></i>
                                Apoyo y asesorias iHub
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('ihub-asesorias')">
                                <i class="fas fa-user-tie"></i>
                                Visitas iHub
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Transferencia Tecnológica -->
                @if (auth()->check() && ($isAdminOrSuper || Gate::allows('menu.transferencia')))
                    <div class="nav-item has-submenu">
                        <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'transferencia-submenu')">
                            <div class="nav-link-content">
                                <i class="fas fa-exchange-alt nav-icon"></i>
                                Transferencia Tecnológica
                            </div>
                            <i class="fas fa-chevron-down chevron"></i>
                        </a>
                        <div class="nav-submenu" id="transferencia-submenu">
                            <a href="{{ route('transferencia.tecnologica.index') }}" class="submenu-item">
                                <i class="fas fa-cogs"></i>
                                Transferencias
                            </a>
                            <a href="{{ url('/transferencia-tecnologica/spin-offs') }}" class="submenu-item">
                                <i class="fas fa-building"></i>
                                Spin-Offs / Startups
                            </a>
                            <a href="{{ route('transferencia.tecnologica.nivel_trl.index') }}" class="submenu-item">
                                <i class="fas fa-chart-line"></i>
                                Niveles TRL
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Propiedad Intelectual -->
                @if (auth()->check() && ($isAdminOrSuper || Gate::allows('menu.propiedad')))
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

                <!-- Gestión de Eventos -->
                @if (auth()->check() && ($isAdminOrSuper || Gate::allows('menu.eventos')))
                    <div class="nav-item has-submenu">
                        <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'eventos-submenu')">
                            <div class="nav-link-content">
                                <i class="fas fa-handshake nav-icon"></i>
                                Gestión de Eventos
                            </div>
                            <i class="fas fa-chevron-down chevron"></i>
                        </a>
                        <div class="nav-submenu" id="eventos-submenu">
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('eventos-dashboard')">
                                <i class="fas fa-tachometer-alt"></i>
                                Dashboard Eventos
                            </a>
                            <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('eventos')">
                                <i class="fas fa-calendar-alt"></i>
                                Gestión de Eventos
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

                <!-- Gestión POI y Dashboard Gerencial -->
                <div class="nav-item has-submenu">
                    <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'poi-submenu')">
                        <div class="nav-link-content">
                            <i class="fas fa-clipboard-list nav-icon"></i>
                            Gestión POI
                        </div>
                        <i class="fas fa-chevron-down chevron"></i>
                    </a>
                    <div class="nav-submenu" id="poi-submenu">
                        <a href="{{ route('poi.index') }}" class="submenu-item">
                            <i class="fas fa-tasks"></i>
                            Tareas POI
                        </a>
                        <a href="{{ route('dashboard.gerencial') }}" class="submenu-item">
                            <i class="fas fa-chart-line"></i>
                            Dashboard Gerencial
                        </a>
                    </div>
                </div>

                <!-- Gestión Administrativa -->
                @if (auth()->check() && ($isAdminOrSuper || Gate::allows('menu.gestion_admin')))
                    <!--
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
                                    </div>-->
                @endif

                <!-- Vinculación y Colaboraciones -->
                @if (auth()->check() && ($isAdminOrSuper || Gate::allows('menu.vinculacion')))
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
                @if (auth()->check() && ($isAdminOrSuper || Gate::allows('menu.evaluacion')))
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
                @if (in_array('indicadores', $allowedSections[$userRole] ?? []))
                    <!--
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
                                    </div> -->
                @endif

                <!-- Propiedad Intelectual (plantilla DOI) -->
                <div class="nav-item">
                    <a href="{{ route('pi.doi') }}" class="nav-link {{ request()->routeIs('pi.doi') ? 'active' : '' }}">
                        <div class="nav-link-content">
                            <i class="fas fa-file-signature nav-icon"></i>
                            PI - DOI
                        </div>
                    </a>
                </div>

                <!-- Reportes y Analytics -->
                @if (auth()->check() && ($isAdminOrSuper || Gate::allows('menu.reportes')))
                    <!--<div class="nav-item">
                                        <a href="{{ route('reportes.analytics') }}" class="nav-link">
                                            <div class="nav-link-content">
                                                <i class="fas fa-chart-area nav-icon"></i>
                                                Reportes y Analytics
                                            </div>
                                        </a>
                                    </div>-->
                    <div class="nav-item">
                        <a href="{{ route('reportes.builder') }}" class="nav-link">
                            <div class="nav-link-content">
                                <i class="fas fa-file-excel nav-icon"></i>
                                Reportes y Analytics Personalizados
                            </div>
                        </a>
                    </div>
                @endif
            @endauth
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid pt-3">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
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
        document.addEventListener('click', function (event) {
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

            // Si es una ruta que ya está manejada por Laravel, simplemente navega
            if (seccion === 'equipos-tabla') {
                window.location.href = '{{ route("equipos.listado") }}';
                return;
            }

            // Rutas específicas del módulo de eventos
            if (seccion === 'eventos-dashboard') {
                window.location.href = '{{ route("eventos.dashboard") }}';
                return;
            }

            // Para otras secciones que podrían necesitar carga dinámica
            document.getElementById('main-content').innerHTML = `
                <div class="loading">
                    <i class="fas fa-spinner fa-spin"></i>
                    <p>Cargando ${seccion}...</p>
                </div>
            `;

            // Manejar otras secciones dinámicas si es necesario
            if (seccion === 'proyectos-tabla' || seccion === 'presupuestos-tabla') {
                window.location.href = `/${seccion}`;
            } else {
                // Para secciones no manejadas, mostrar mensaje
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
                                    <br>
                                    Pronto estará disponible para su uso.
                                </p>
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Cargando...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }

            // Actualizar la URL sin recargar la página
            history.pushState(null, '', `/${seccion}`);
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
        document.getElementById('globalModal').addEventListener('click', function (e) {
            if (e.target === this) {
                cerrarModal();
            }
        });

        // Debug al cargar página
        document.addEventListener('DOMContentLoaded', function () {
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
            dniInput.addEventListener('input', function () {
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

    <!-- Cargar los assets compilados con Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Alpine ya se inicializa dentro de app.js vía Vite; evitar doble carga -->
    <!-- Chart.js para gráficos -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <!-- SweetAlert2 global -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @livewireScripts
    <script>
        window.addEventListener('toast', (e) => {
            const { type = 'success', message = '' } = e.detail || {};
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.innerHTML = `<span class="icon">${type === 'success' ? '✔' : '⚠'}</span><span>${message}</span>`;
            document.body.appendChild(toast);
            setTimeout(() => { toast.remove(); }, 3000);
        });

        // Confirmación elegante para formularios con data-confirm
        document.addEventListener('submit', function (e) {
            const form = e.target.closest('form[data-confirm]');
            if (!form) return;
            e.preventDefault();
            const msg = form.getAttribute('data-confirm') || '¿Confirmas la acción?';
            Swal.fire({
                title: 'Confirmación',
                text: msg,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, continuar',
                cancelButtonText: 'Cancelar'
            }).then((r) => { if (r.isConfirmed) { form.submit(); } });
        });

        // Limpieza de backdrops heredados (evita fondo negro persistente)
        function limpiarBackdrops() {
            document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
        }
        document.addEventListener('DOMContentLoaded', limpiarBackdrops);
        window.addEventListener('modal-closed', limpiarBackdrops);
    </script>

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'success', message: "{{ addslashes(session('success')) }}" } }));
            });
        </script>
    @endif
    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'error', message: "{{ addslashes(session('error')) }}" } }));
            });
        </script>
    @endif

    @stack('modals')
    @stack('scripts')
    <!-- jQuery + Select2 JS para selects mejorados -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // Mejora UX para selects múltiples de áreas con Select2 si está cargado
        document.addEventListener('DOMContentLoaded', function () {
            if (window.jQuery && jQuery().select2) {
                jQuery('.js-areas-select').select2({
                    width: '100%',
                    placeholder: function () { return jQuery(this).data('placeholder') || 'Selecciona áreas'; },
                    allowClear: true
                });
            }
            // Visor de PDF en modal simple
            document.body.addEventListener('click', function (e) {
                var a = e.target.closest('.js-view-pdf');
                if (!a) return;
                e.preventDefault();
                var url = a.getAttribute('data-pdf-url');
                var modal = document.createElement('div');
                modal.style.position = 'fixed'; modal.style.inset = '0'; modal.style.background = 'rgba(0,0,0,0.65)'; modal.style.zIndex = '1050';
                modal.innerHTML = '<div style="position:absolute;top:5%;left:5%;width:90%;height:90%;background:#fff;border-radius:8px;box-shadow:0 10px 30px rgba(0,0,0,.3);overflow:hidden">' +
                    '<div style="display:flex;justify-content:space-between;align-items:center;padding:8px 12px;border-bottom:1px solid #e5e7eb">' +
                    '<strong>Vista previa PDF</strong>' +
                    '<button id="pdfCloseBtn" style="border:none;background:#ef4444;color:#fff;border-radius:6px;padding:6px 10px;cursor:pointer">Cerrar</button>' +
                    '</div>' +
                    '<iframe src="' + url + '#toolbar=1&navpanes=0&scrollbar=1" style="width:100%;height:calc(100% - 42px);border:0"></iframe>' +
                    '</div>';
                document.body.appendChild(modal);
                modal.addEventListener('click', function (ev) { if (ev.target === modal || ev.target.id === 'pdfCloseBtn') { modal.remove(); } });
            });
        });
    </script>
</body>

</html>