<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sistema DITT</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
     <!--- favicon-->
    <link rel="icon" type="image/x-icon" href="{{ asset('images/inicio/favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/inicio/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/inicio/favicon.png') }}">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Bootstrap 4 solo para paginación y componentes -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <style>
     /* =====================================================
   CSS COMPLETO SISTEMA DITT - CORREGIDO
   ===================================================== */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: #f7f9fc;
    color: #2d3748;
    line-height: 1.5;
}

/* =====================================================
   SIDEBAR - CORREGIDO PARA FUNCIONAR CON SUBMENU
   ===================================================== */
.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 280px; /* Aumentado para mejor visibilidad */
    height: 100vh;
    background: #ffffff;
    border-right: 1px solid #e2e8f0;
    z-index: 1000;
    overflow-y: auto;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.sidebar-header {
    padding: 20px;
    border-bottom: 1px solid #e2e8f0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.logo {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #ffffff;
    font-weight: 700;
    font-size: 18px;
}

.logo i {
    font-size: 24px;
    color: #ffd700;
}

.nav-menu {
    padding: 16px 0;
}

.nav-item {
    margin: 0 12px 6px 12px;
}

/* =====================================================
   NAV LINKS - MEJORADOS
   ===================================================== */
.nav-link {
    display: flex;
    align-items: center;
    padding: 14px 16px;
    color: #718096;
    text-decoration: none;
    border-radius: 10px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    justify-content: space-between;
    position: relative;
}

.nav-link:hover {
    background: linear-gradient(135deg, #edf2f7, #f7fafc);
    color: #2d3748;
    transform: translateX(4px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.nav-link.active {
    background: linear-gradient(135deg, #3182ce, #4299e1);
    color: white;
    box-shadow: 0 4px 15px rgba(49, 130, 206, 0.4);
}

.nav-link-content {
    display: flex;
    align-items: center;
    gap: 12px;
}

.nav-link i.nav-icon {
    width: 20px;
    font-size: 16px;
    text-align: center;
}

.nav-link .chevron {
    font-size: 12px;
    transition: transform 0.3s ease;
    opacity: 0.7;
}

.nav-link .chevron.rotated {
    transform: rotate(180deg);
}

/* =====================================================
   SUBMENU - CORREGIDO PARA MOSTRAR TODAS LAS OPCIONES
   ===================================================== */
.nav-submenu {
    background: #f8fafc;
    border-radius: 8px;
    margin: 8px 0 4px 0;
    border-left: 3px solid #3182ce;
    overflow: hidden;
    max-height: 0;
    opacity: 0;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
}

.nav-submenu.open {
    max-height: 400px; /* Aumentado para 6+ opciones */
    opacity: 1;
}

.submenu-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px 12px 28px;
    color: #718096;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    transition: all 0.2s ease;
    border-left: 3px solid transparent;
    position: relative;
    cursor: pointer;
    border-bottom: 1px solid rgba(226, 232, 240, 0.5);
}

.submenu-item:last-child {
    border-bottom: none;
}

.submenu-item:hover {
    background: linear-gradient(135deg, #ffffff, #f7fafc);
    color: #3182ce;
    border-left-color: #3182ce;
    padding-left: 32px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transform: translateX(2px);
}

.submenu-item i {
    width: 16px;
    font-size: 13px;
    color: #cbd5e0;
    transition: all 0.2s ease;
    text-align: center;
}

.submenu-item:hover i {
    color: #3182ce;
    transform: scale(1.1);
}

/* =====================================================
   MAIN CONTENT
   ===================================================== */
.main-content {
    margin-left: 280px; /* Ajustado al nuevo ancho del sidebar */
    min-height: 100vh;
    transition: margin-left 0.3s ease;
}

/* =====================================================
   HEADER
   ===================================================== */
.header {
    background: white;
    padding: 20px 32px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 100;
}

.header-title {
    font-size: 28px;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 4px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.header-subtitle {
    color: #718096;
    font-size: 14px;
    font-weight: 500;
}

/* =====================================================
   USER MENU - CORREGIDO
   ===================================================== */
.user-menu-container {
    position: relative;
}

.user-menu {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 16px;
    border-radius: 12px;
    background: #f7fafc;
    cursor: pointer;
    transition: all 0.2s;
    border: 1px solid #e2e8f0;
}

.user-menu:hover {
    background: #edf2f7;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transform: translateY(-1px);
}

.user-avatar {
    width: 36px;
    height: 36px;
    background: linear-gradient(135deg, #3182ce, #4299e1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 14px;
    box-shadow: 0 2px 8px rgba(49, 130, 206, 0.3);
}

.user-info {
    display: flex;
    flex-direction: column;
}

.user-name {
    font-weight: 600;
    font-size: 14px;
    color: #2d3748;
}

.user-role {
    font-size: 12px;
    color: #718096;
}

/* =====================================================
   DROPDOWN - CORREGIDO
   ===================================================== */
.user-dropdown {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    border: 1px solid #e2e8f0;
    min-width: 200px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.3s ease;
    z-index: 10000;
}

.user-dropdown.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.dropdown-content {
    padding: 8px 0;
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 16px;
    color: #718096;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.2s;
    border: none;
    background: none;
    width: 100%;
    text-align: left;
    cursor: pointer;
    font-weight: 500;
}

.dropdown-item:hover {
    background: #f7fafc;
    color: #2d3748;
}

.dropdown-item.logout {
    color: #e53e3e;
}

.dropdown-item.logout:hover {
    background: #fed7d7;
}

.dropdown-item i {
    width: 16px;
    text-align: center;
}

.dropdown-divider {
    height: 1px;
    background: #e2e8f0;
    margin: 8px 0;
}

/* =====================================================
   CONTENT AREA
   ===================================================== */
.content {
    padding: 32px;
}

/* =====================================================
   CARDS
   ===================================================== */
.card {
    background: white;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
}

.card:hover {
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}

.card-header {
    padding: 24px 28px;
    border-bottom: 1px solid #f7fafc;
    background: linear-gradient(135deg, #f7fafc, #edf2f7);
}

.card-title {
    font-size: 20px;
    font-weight: 700;
    color: #2d3748;
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 6px;
}

.card-subtitle {
    color: #718096;
    font-size: 14px;
    font-weight: 500;
}

.card-body {
    padding: 0;
}

/* =====================================================
   BUTTONS
   ===================================================== */
.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    border-radius: 10px;
    border: none;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    position: relative;
    overflow: hidden;
}

.btn-primary {
    background: linear-gradient(135deg, #3182ce, #4299e1);
    color: white;
    box-shadow: 0 4px 15px rgba(49, 130, 206, 0.4);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #2c5aa0, #3182ce);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(49, 130, 206, 0.5);
}

.btn-secondary {
    background: #edf2f7;
    color: #4a5568;
    border: 1px solid #e2e8f0;
}

.btn-secondary:hover {
    background: #e2e8f0;
    transform: translateY(-1px);
}

/* =====================================================
   TABLE
   ===================================================== */
.table {
    width: 100%;
    border-collapse: collapse;
}

.table th {
    background: linear-gradient(135deg, #f7fafc, #edf2f7);
    padding: 16px 28px;
    text-align: left;
    font-weight: 700;
    font-size: 12px;
    color: #718096;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    border-bottom: 2px solid #e2e8f0;
}

.table td {
    padding: 20px 28px;
    border-bottom: 1px solid #f7fafc;
    font-size: 14px;
    transition: all 0.2s ease;
}

.table tr:hover {
    background: #f7fafc;
    transform: scale(1.01);
}

/* =====================================================
   BADGES
   ===================================================== */
.project-code {
    background: linear-gradient(135deg, #3182ce, #4299e1);
    color: white;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    box-shadow: 0 2px 4px rgba(49, 130, 206, 0.3);
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.status-active {
    background: linear-gradient(135deg, #c6f6d5, #9ae6b4);
    color: #22543d;
}

.status-inactive {
    background: linear-gradient(135deg, #fed7d7, #fbb6ce);
    color: #742a2a;
}

/* =====================================================
   ACTION BUTTONS
   ===================================================== */
.action-btn {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    border: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    margin: 0 4px;
    font-size: 14px;
}

.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.action-btn.view {
    background: linear-gradient(135deg, #bee3f8, #90cdf4);
    color: #2c5aa0;
}

.action-btn.edit {
    background: linear-gradient(135deg, #fbb6ce, #f687b3);
    color: #97266d;
}

/* =====================================================
   PROJECT INFO
   ===================================================== */
.project-info h4 {
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 4px;
    font-size: 16px;
}

.project-info p {
    color: #718096;
    font-size: 13px;
    font-weight: 500;
}

/* =====================================================
   MODAL
   ===================================================== */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 10000;
    backdrop-filter: blur(5px);
}

.modal.active {
    display: flex;
}

.modal-content {
    background: white;
    border-radius: 16px;
    width: 90%;
    max-width: 700px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}

.modal-header {
    padding: 24px 28px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(135deg, #f7fafc, #edf2f7);
}

.modal-title {
    font-size: 20px;
    font-weight: 700;
    color: #2d3748;
}

.modal-close {
    background: none;
    border: none;
    font-size: 24px;
    color: #718096;
    cursor: pointer;
    padding: 8px;
    border-radius: 8px;
    transition: all 0.2s ease;
}

.modal-close:hover {
    background: #e2e8f0;
    color: #e53e3e;
}

.modal-body {
    padding: 28px;
}

/* =====================================================
   FORM STYLES
   ===================================================== */
.form-group {
    margin-bottom: 24px;
}

.form-label {
    display: block;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 8px;
    font-size: 14px;
}

.form-input {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    font-size: 14px;
    transition: all 0.3s ease;
    font-weight: 500;
}

.form-input:focus {
    outline: none;
    border-color: #3182ce;
    box-shadow: 0 0 0 4px rgba(49, 130, 206, 0.1);
    transform: translateY(-1px);
}

.form-textarea {
    resize: vertical;
    min-height: 100px;
}

/* =====================================================
   LOADING
   ===================================================== */
.loading {
    text-align: center;
    padding: 60px;
    color: #718096;
}

.loading i {
    font-size: 32px;
    animation: spin 1s linear infinite;
    margin-bottom: 16px;
    color: #3182ce;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* =====================================================
   RESPONSIVE
   ===================================================== */
@media (max-width: 1024px) {
    .sidebar {
        width: 260px;
    }

    .main-content {
        margin-left: 260px;
    }
}

@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s;
        width: 280px;
    }

    .sidebar.open {
        transform: translateX(0);
    }

    .main-content {
        margin-left: 0;
    }

    .content {
        padding: 20px;
    }

    .header {
        padding: 16px 20px;
    }

    .table th,
    .table td {
        padding: 12px 16px;
    }

    .nav-submenu.open {
        max-height: 350px; /* Ajustado para móvil */
    }
}

/* =====================================================
   EMPTY STATE
   ===================================================== */
.empty-state {
    text-align: center;
    padding: 80px 32px;
    color: #718096;
}

.empty-state i {
    font-size: 64px;
    margin-bottom: 20px;
    opacity: 0.5;
    color: #cbd5e0;
}

.empty-state h3 {
    color: #2d3748;
    margin-bottom: 12px;
    font-size: 20px;
    font-weight: 700;
}

/* =====================================================
   UTILITY CLASSES
   ===================================================== */
.text-center { text-align: center; }
.text-right { text-align: right; }
.mb-0 { margin-bottom: 0; }
.mb-2 { margin-bottom: 8px; }
.mb-4 { margin-bottom: 16px; }
.mt-2 { margin-top: 8px; }
.mt-4 { margin-top: 16px; }

/* =====================================================
   ANIMATIONS
   ===================================================== */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.fade-in {
    animation: fadeIn 0.6s ease-out;
}

/* =====================================================
   SCROLLBAR CUSTOM
   ===================================================== */
.sidebar::-webkit-scrollbar {
    width: 6px;
}

.sidebar::-webkit-scrollbar-track {
    background: #f7fafc;
}

.sidebar::-webkit-scrollbar-thumb {
    background: #cbd5e0;
    border-radius: 3px;
}

.sidebar::-webkit-scrollbar-thumb:hover {
    background: #a0aec0;
}
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <i class="fas fa-lightbulb"></i>
                Sistema DITT
            </div>
        </div>

        <nav class="nav-menu">
            <!-- Dashboard -->
            <div class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <div class="nav-link-content">
                        <i class="fas fa-tachometer-alt nav-icon"></i>
                        Dashboard
                    </div>
                </a>
            </div>

            <!-- 👥 GESTIÓN DE PERSONAS/USUARIOS -->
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

            <!-- 🚀 GESTIÓN DE PROYECTOS -->
            <div class="nav-item has-submenu">
                <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'proyectos-submenu')">
                    <div class="nav-link-content">
                        <i class="fas fa-project-diagram nav-icon"></i>
                        Gestión de Proyectos
                    </div>
                    <i class="fas fa-chevron-down chevron"></i>
                </a>

                <div class="nav-submenu" id="proyectos-submenu">
                    <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('proyectos-configurar')">
                        <i class="fas fa-cogs"></i>
                        Listado y Consultas
                    </a>
                    <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('proyectos-crear')">
                        <i class="fas fa-plus-circle"></i>
                        Registro  y Configuración
                    </a>
                    <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('proyectos-listar')">
                        <i class="fas fa-folder-open"></i>
                        Equipos y Participantes
                    </a>
                    <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('proyectos-configurar')">
                        <i class="fas fa-cogs"></i>
                        Presupuesto y Recursos
                    </a>
                </div>
            </div>

            <!-- 💡 INNOVACIÓN -->
            <div class="nav-item has-submenu">
                <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'innovacion-submenu')">
                    <div class="nav-link-content">
                        <i class="fas fa-lightbulb nav-icon"></i>
                        Innovación
                    </div>
                    <i class="fas fa-chevron-down chevron"></i>
                </a>

                <div class="nav-submenu" id="innovacion-submenu">
                    <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('proyectos-innovacion')">
                        <i class="fas fa-rocket"></i>
                        Proyectos de Innovación
                    </a>
                    <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('semilleros-innovacion')">
                        <i class="fas fa-seedling"></i>
                        Semilleros de Innovación
                    </a>
                    <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('concursos-postulaciones')">
                        <i class="fas fa-trophy"></i>
                        Concursos y Postulaciones
                    </a>
                    <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('eventos-innovacion')">
                        <i class="fas fa-calendar-alt"></i>
                        Eventos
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

            <!-- 📜 PROPIEDAD INTELECTUAL -->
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
                        Solicitudes y Registro de patentes
                    </a>
                    <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('solicitudes-patentes')">
                        <i class="fas fa-file-signature"></i>
                        Seguimiento de pagos indicopi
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

            <!-- 🔄 TRANSFERENCIA -->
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


            <!-- 🏛️ EVENTOS -->
            <div class="nav-item has-submenu">
                <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'eventos-submenu')">
                    <div class="nav-link-content">
                        <i class="fas fa-handshake nav-icon"></i>
                        Gestión de eventos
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
                        Proyectos eventos
                    </a>
                    <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('participantes-eventos')">
                        <i class="fas fa-users"></i>
                        Participantes
                    </a>
                </div>
            </div>

             <!-- 🏛️ EGESTION ADMNISTRATIVA -->
            <div class="nav-item has-submenu">
                <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'gestion-administrativa-submenu')">
                    <div class="nav-link-content">
                        <i class="fas fa-handshake nav-icon"></i>
                        Gestión admnistrativa
                    </div>
                    <i class="fas fa-chevron-down chevron"></i>
                </a>

                <div class="nav-submenu" id="gestion-administrativa-submenu">
                    <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('gestiones-administrativas')">
                        <i class="fas fa-university"></i>
                        Gestiones administrativa
                    </a>
                    <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('oficinas')">
                        <i class="fas fa-file-contract"></i>
                        Oficinas
                    </a>
                    <a href="javascript:void(0)" class="submenu-item" onclick="navegarA('unidades-academicas')">
                        <i class="fas fa-users"></i>
                        Unidades Academicas
                    </a>
                </div>
            </div>

            <!-- 🏛️ VINCULACIÓN Y COLABORACIONES -->
            <div class="nav-item has-submenu">
                <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'vinculacion-submenu')">
                    <div class="nav-link-content">
                        <i class="fas fa-handshake nav-icon"></i>
                        Vinculación y Colaboraciones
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

            <!-- 📋 GESTIÓN DE EVALUACIÓN -->
            <div class="nav-item has-submenu">
                <a href="javascript:void(0)" class="nav-link" onclick="toggleSubmenu(event, 'evaluacion-submenu')">
                    <div class="nav-link-content">
                        <i class="fas fa-clipboard-check nav-icon"></i>
                        Evaluación y Seguimiento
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

            <!-- 📊 GESTIÓN DE INDICADORES Y KPIs -->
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

            <!-- 📈 REPORTES Y ANALYTICS -->
            <div class="nav-item">
                <a href="javascript:void(0)" class="nav-link" onclick="navegarA('reportes-analytics')">
                    <div class="nav-link-content">
                        <i class="fas fa-chart-area nav-icon"></i>
                        Reportes y Analytics
                    </div>
                </a>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <header class="header">
            <div>
                <h1 class="header-title" id="page-title">@yield('page-title', 'Dashboard Principal')</h1>
                <p class="header-subtitle" id="page-subtitle">@yield('page-subtitle', 'Administra todos los proyectos')</p>
            </div>

            <!-- USER MENU CORREGIDO -->
            <div class="user-menu-container">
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

                <!-- DROPDOWN CORREGIDO -->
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
                <button class="modal-close" onclick="cerrarModal()">&times;</button>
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

            // Actualizar título según la sección
            const titulos = {
                'usuarios-crear': { titulo: 'Crear Usuario', subtitulo: 'Agregar nuevos usuarios al sistema' },
                'usuarios-listar': { titulo: 'Lista de Usuarios', subtitulo: 'Administrar usuarios existentes' },
                'usuarios-permisos': { titulo: 'Gestionar Permisos', subtitulo: 'Configurar roles y permisos' },
                'proyectos-crear': { titulo: 'Crear Proyecto', subtitulo: 'Registrar nuevo proyecto de innovación' },
                'proyectos-listar': { titulo: 'Lista de Proyectos', subtitulo: 'Administrar todos los proyectos registrados' },
                'proyectos-configurar': { titulo: 'Configurar Proyecto', subtitulo: 'Configuración avanzada de proyectos' },
                'proyectos-innovacion': { titulo: 'Proyectos de Innovación', subtitulo: 'Gestión de proyectos en fase de innovación' },
                'semilleros-innovacion': { titulo: 'Semilleros de Innovación', subtitulo: 'Grupos de investigación e innovación' },
                'concursos-postulaciones': { titulo: 'Concursos y Postulaciones', subtitulo: 'Participación en convocatorias' },
                'eventos-innovacion': { titulo: 'Eventos de Innovación', subtitulo: 'Gestión de eventos y actividades' },
                'proyectos-ihub': { titulo: 'Proyectos iHub', subtitulo: 'Proyectos del centro de innovación' },
                'ihub-asesorias': { titulo: 'iHub Asesorías', subtitulo: 'Servicios de asesoría especializada' },
                'evaluacion-crear': { titulo: 'Crear Evaluación', subtitulo: 'Diseñar criterios de evaluación' },
                'evaluacion-resultados': { titulo: 'Resultados de Evaluación', subtitulo: 'Análisis de resultados obtenidos' },
                'evaluacion-reportes': { titulo: 'Reportes de Evaluación', subtitulo: 'Generar informes detallados' },
                'seguimiento-progreso': { titulo: 'Progreso del Proyecto', subtitulo: 'Monitorear avance y milestones' },
                'seguimiento-indicadores': { titulo: 'Indicadores de Seguimiento', subtitulo: 'KPIs y métricas del proyecto' },
                'seguimiento-alertas': { titulo: 'Alertas y Notificaciones', subtitulo: 'Sistema de alertas automáticas' }
            };

            const info = titulos[seccion] || { titulo: 'Sección', subtitulo: 'Descripción de la sección' };

            // Actualizar títulos
            document.getElementById('page-title').textContent = info.titulo;
            document.getElementById('page-subtitle').textContent = info.subtitulo;

            // Simular carga de contenido
            document.getElementById('main-content').innerHTML = `
                <div class="loading">
                    <i class="fas fa-spinner"></i>
                    <p>Cargando ${info.titulo.toLowerCase()}...</p>
                </div>
            `;

            // 🚀 CARGAR ESPECÍFICO PARA PROYECTOS DE INNOVACIÓN
            if (seccion === 'proyectos-innovacion') {
                fetch('/proyectos-innovacion-content')
                    .then(response => {
                        console.log('Respuesta del servidor para proyectos-innovacion:', response.status);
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
            } else if (seccion === 'proyectos-listar') {
                // Cargar el componente proyectos-tabla.blade.php
                fetch('/proyectos-content')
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
                                        <button class="btn btn-primary" onclick="navegarA('proyectos-listar')">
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
                                    ${info.titulo}
                                </h3>
                                <p class="card-subtitle">${info.subtitulo}</p>
                            </div>
                            <div class="card-body" style="padding: 40px; text-align: center;">
                                <div style="background: linear-gradient(135deg, #edf2f7, #f7fafc); border-radius: 12px; padding: 30px; margin: 20px 0;">
                                    <i class="fas fa-tools" style="font-size: 48px; color: #3182ce; margin-bottom: 20px;"></i>
                                    <h4 style="color: #2d3748; margin-bottom: 10px;">Sección en Desarrollo</h4>
                                    <p style="color: #718096; margin-bottom: 20px;">
                                        Esta funcionalidad está siendo desarrollada.
                                        <br>La sección <strong>"${info.titulo}"</strong> estará disponible próximamente.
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
            console.log('Sistema DITT con submenus desplegables cargado correctamente');
        });

        // === UTILIDADES WIZARD =====
        function nuevoProyecto() {
            wizardProyectoId = null;
            fetch('/dashboard-form-proyecto')
                .then(response => response.text())
                .then(html => {
                    // Asegurarse de que el formulario tenga el ID correcto
                    const modalContent = `<div id="wizard-container">
                        <form id="wizard-form" class="wizard-form">
                            <div id="wizard-pasos" class="wizard-pasos">
                                <div class="wizard-paso" id="paso-proyecto">
                                    <h4>Información del Proyecto</h4>
                                    ${html}
                                </div>
                                <!-- Los demás pasos se cargarán dinámicamente -->
                            </div>
                            <div id="wizard-errors" class="alert alert-danger d-none"></div>
                            <div class="wizard-botones mt-4">
                                <button type="button" class="btn btn-secondary wizard-btn-anterior" style="display: none;" onclick="wizardMostrarPaso('proyecto', event)">
                                    <i class="fas fa-arrow-left"></i> Anterior
                                </button>
                                <button type="button" class="btn btn-primary wizard-btn-siguiente" onclick="wizardMostrarPaso('vinculacion', event)">
                                    Siguiente <i class="fas fa-arrow-right"></i>
                                </button>
                                <button type="button" class="btn btn-success wizard-btn-guardar" style="display: none;" onclick="wizardGuardarProyecto(event)">
                                    <i class="fas fa-save"></i> Guardar Proyecto
                                </button>
                            </div>
                        </form>
                    </div>`;
                    
                    abrirModal('Nuevo Proyecto', modalContent);
                    
                    // Inicializar el wizard
                    wizardCurrentStep = 'proyecto';
                    
                    // Mostrar el primer paso
                    document.querySelectorAll('.wizard-paso').forEach(step => {
                        step.classList.add('d-none');
                    });
                    document.querySelector('#paso-proyecto')?.classList.remove('d-none');
                });
        }
        
        function wizardMostrarPaso(paso, event) {
            event.preventDefault();
            const pasoActual = wizardCurrentStep;
            const pasoSiguiente = paso;
            const pasos = ['proyecto', 'vinculacion', 'integrantes'];
            const indiceActual = pasos.indexOf(pasoActual);
            const indiceSiguiente = pasos.indexOf(pasoSiguiente);
            
            if (indiceSiguiente > indiceActual) {
                // Validar el paso actual antes de avanzar
                const form = document.getElementById('wizard-form');
                const errores = validarPaso(pasoActual, new FormData(form));
                if (errores.length > 0) {
                    mostrarErroresValidacion(form, errores);
                    return;
                }
            }
            
            // Ocultar el paso actual
            document.querySelector(`#paso-${pasoActual}`)?.classList.add('d-none');
            
            // Mostrar el paso siguiente
            document.querySelector(`#paso-${pasoSiguiente}`)?.classList.remove('d-none');

            // Si es el paso proyecto, inicializar el autocompletado de DNI asesor
            if (pasoSiguiente === 'proyecto' && typeof inicializarDniAsesorWizard === 'function') {
                inicializarDniAsesorWizard();
            }
            
            // Actualizar el paso actual
            wizardCurrentStep = pasoSiguiente;
            
            // Actualizar los botones de navegación
            actualizarBotonesNavegacion();
        }
        
        function limpiarErrores() {
            const box = document.getElementById('wizard-errors');
            if (box) {
                box.classList.add('d-none');
                box.innerHTML = '';
            }
            document.querySelectorAll('.is-invalid').forEach(e => e.classList.remove('is-invalid'));
            document.querySelectorAll('.invalid-feedback').forEach(e => e.textContent = '');
        }
        
        function mostrarErroresValidacion(form, errors) {
            form.querySelectorAll('.invalid-feedback').forEach(e => e.textContent = '');
            form.querySelectorAll('.is-invalid').forEach(e => e.classList.remove('is-invalid'));
            for (const campo in errors) {
                errors[campo].forEach(msg => {
                    let input = form.querySelector(`[name='${campo}']`);
                    // Para arrays tipo integrantes.0.dni
                    if (!input && campo.includes('.')) {
                        const partes = campo.split('.');
                        if (partes.length === 2) {
                            input = form.querySelector(`[name^='${partes[0]}'][name$='[${partes[1]}]']`);
                        }
                    }
                    if (input) {
                        input.classList.add('is-invalid');
                        let feedback = input.parentElement.querySelector('.invalid-feedback');
                        if (feedback) feedback.textContent = msg;
                    }
                });
            }
        }
        
        function wizardMostrarPasoVinculacion() {
            fetch('/dashboard-form-vinculacion?proyecto_id='+wizardProyectoId)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody').innerHTML = `<div id='paso-vinculacion' class='wizard-paso'>${html}</div>`;
                        limpiarErrores();
                        repopularFormularioPaso('vinculacion');
                        wizardCurrentStep='vinculacion';
                        actualizarBotonesNavegacion();
                });
        }
        
        function wizardAnterior() {
            fetch('/dashboard-form-proyecto/'+wizardProyectoId)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody').innerHTML = `<div id='paso-proyecto' class='wizard-paso'>${html}</div>`;
                     limpiarErrores();
                     repopularFormularioPaso('proyecto');
                     if (typeof inicializarDniAsesorWizard === 'function') {
                         inicializarDniAsesorWizard();
                     }
                     wizardCurrentStep='proyecto';
                     actualizarBotonesNavegacion();
                    agregarWizardBotonSiguiente(true);
                });
        }
        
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
        
        function editarProyecto(id) {
            wizardProyectoId = id;
            fetch(`/dashboard-form-proyecto/${id}`)
                .then(response => response.text())
                .then(html => {
                    abrirModal('Editar Proyecto', `<div id='wizardPaso1'>${html}</div>`);
                    agregarWizardBotonSiguiente(true);
                });
        }
        
        function wizardGuardarProyecto(form, esEdicion = false) {
            const data = new FormData(form);
            const btn = form.querySelector('button[type=button]');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Guardando...';
            }

            fetch(esEdicion ? `/proyectos/${wizardProyectoId}` : '/proyectos', {
                method: esEdicion ? 'PUT' : 'POST',
                body: data,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(async response => {
                if (response.status === 422) {
                    const errors = await response.json();
                    
                    // Limpiar errores anteriores
                    form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                    form.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
                    
                    // Mostrar todos los errores
                    for (const [field, messages] of Object.entries(errors.errors)) {
                        const input = form.querySelector(`[name="${field}"]`);
                        if (input) {
                            input.classList.add('is-invalid');
                            const feedback = input.nextElementSibling;
                            if (feedback && feedback.classList.contains('invalid-feedback')) {
                                feedback.textContent = messages.join(', ');
                            }
                        }
                    }
                    
                    throw new Error('Errores de validación: ' + Object.values(errors.errors).flat().join(', '));
                }
                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.message || 'Error del servidor');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    wizardProyectoId = data.id;
                    wizardMostrarPasoVinculacion();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const alert = document.createElement('div');
                alert.className = 'alert alert-danger mt-3';
                alert.innerHTML = `<strong>Error:</strong> ${error.message}`;
                form.prepend(alert);
            })
            .finally(() => {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = "Siguiente <i class='fas fa-arrow-right'></i>";
                }
            });
        }
        
        function actualizarTabla() {
            location.reload();
        }
        
        // ===== WIZARD CONFIGURACIÓN Y VALIDACIÓN =====
        // Inicialización global del wizard
        window.wizardData = {
            proyecto: {},
            vinculacion: {},
            integrantes: []
        };
        
        // Inicializar variables globales del wizard
        let wizardCurrentStep = 'proyecto'; // Paso inicial
        const wizardSteps = ['proyecto', 'vinculacion', 'integrantes']; // Orden de los pasos

        // Configuración de validación por paso (global)
        window.wizardConfig = {
            proyecto: {
                required: ['titulo', 'problema', 'solucion', 'id_escuela', 'id_linea_investigacion'],
                fields: {
                    'titulo': 'El título es obligatorio',
                    'problema': 'El problema es obligatorio',
                    'solucion': 'La solución es obligatoria',
                    'id_escuela': 'Debe seleccionar una escuela',
                    'id_linea_investigacion': 'Debe seleccionar una línea de investigación'
                },
                validate: (data) => {
                    const required = ['titulo', 'problema', 'solucion', 'id_escuela', 'id_linea_investigacion'];
                    return required.every(field => data[field] && data[field].toString().trim() !== '');
                }
            },
            vinculacion: {
                required: ['nombre_institucion', 'tipo_convenio'],
                fields: {
                    'nombre_institucion': 'El nombre de la institución es obligatorio',
                    'tipo_convenio': 'El tipo de convenio es obligatorio'
                },
                validate: (data) => {
                    return data.nombre_institucion && data.nombre_institucion.trim() !== '' && 
                           data.tipo_convenio && data.tipo_convenio.trim() !== '';
                }
            },
            integrantes: {
                required: ['integrantes'],
                fields: {
                    'integrantes': 'Debe agregar al menos un integrante'
                },
                validate: (data) => {
                    return data.integrantes && Array.isArray(data.integrantes) && data.integrantes.length > 0;
                }
            }
        };

        // Función para validar un paso del wizard
        function validarPaso(paso, formData) {
            // Verificar que el paso existe en la configuración
            if (!window.wizardConfig || !window.wizardConfig[paso]) {
                console.error('Configuración no encontrada para el paso:', paso);
                return ['Error de configuración del formulario. Por favor, recargue la página.'];
            }
            
            const config = window.wizardConfig[paso];
            const errors = [];
            
            // Validar campos requeridos
            if (config.required && Array.isArray(config.required)) {
                config.required.forEach(field => {
                    try {
                        let value = formData.get(field);
                        
                        // Si no se encuentra el campo directamente, intentar con notación de array (ej: proyecto[titulo])
                        if ((value === null || value === '') && field.indexOf('[') === -1) {
                            value = formData.get(`${paso}[${field}]`);
                        }
                        
                        if (value === null || value === undefined || value === '') {
                            const errorMsg = (config.fields && config.fields[field]) || 
                                           `El campo ${field} es obligatorio`;
                            errors.push(errorMsg);
                        }
                    } catch (e) {
                        console.error('Error validando campo', field, ':', e);
                        errors.push(`Error validando el campo ${field}`);
                    }
                });
            }
            
            // Validación personalizada si existe
            if (typeof config.validate === 'function') {
                try {
                    const data = {};
                    // Convertir FormData a objeto
                    formData.forEach((value, key) => {
                        // Manejar notación de array (ej: proyecto[titulo])
                        if (key.includes('[') && key.includes(']')) {
                            const [parent, child] = key.split(/\[|\]/).filter(Boolean);
                            if (!data[parent]) data[parent] = {};
                            data[parent][child] = value;
                        } else {
                            data[key] = value;
                        }
                    });
                    
                    if (!config.validate(data)) {
                        const defaultError = config.required && config.required.length > 0 && config.fields ? 
                                          config.fields[config.required[0]] : 'Error de validación';
                        errors.push(defaultError);
                    }
                } catch (e) {
                    console.error('Error en validación personalizada:', e);
                    errors.push('Error en la validación del formulario');
                }
            }
            
            console.log(`Validación del paso ${paso}:`, errors.length > 0 ? errors : 'Válido');
            return errors;
        }

        // Función para guardar datos del paso actual
        function guardarPasoActual(paso, form) {
            const formData = new FormData(form);
            
            // Convertir FormData a objeto
            const data = {};
            formData.forEach((value, key) => {
                // Manejar campos anidados (ej: proyecto[titulo])
                if (key.includes('[') && key.includes(']')) {
                    const [parent, child] = key.split(/\[|\]/).filter(Boolean);
                    if (!data[parent]) data[parent] = {};
                    data[parent][child] = value;
                } else {
                    data[key] = value;
                }
            });
            
            // Actualizar wizardData según el paso
            switch(paso) {
                case 'proyecto':
                    wizardData.proyecto = { ...wizardData.proyecto, ...(data.proyecto || data) };
                    break;
                case 'vinculacion':
                    wizardData.vinculacion = { ...wizardData.vinculacion, ...(data.vinculacion || data) };
                    break;
                case 'integrantes':
                    wizardData.integrantes = data.integrantes || [];
                    break;
            }
            
            console.log('Datos guardados para paso:', paso, wizardData);
        }
        // ===== END WIZARD ALMACENAMIENTO PROGRESIVO =====
        
        // ===== WIZARD NAVEGACIÓN Y ENVÍO =====
        function wizardMostrarPaso(siguientePaso, event) {
            // Prevenir el comportamiento por defecto del botón
            if (event) event.preventDefault();
            
            console.log('Mostrando paso:', { current: wizardCurrentStep, siguiente: siguientePaso });
            
            // Obtener el formulario correcto
            const currentForm = document.querySelector('#wizard-form');
            if (!currentForm) {
                console.error('No se encontró el formulario del wizard');
                alert('Error: No se pudo encontrar el formulario. Por favor, recargue la página.');
                return false;
            }
            
            // Si estamos en el paso de integrantes, asegurarse de que wizardData.integrantes esté actualizado
            if (wizardCurrentStep === 'integrantes') {
                const integrantes = [];
                document.querySelectorAll('.integrante-item').forEach(item => {
                    const dni = item.querySelector('[name^="integrantes["][name$="[dni]"]')?.value;
                    const nombres = item.querySelector('[name^="integrantes["][name$="[nombres]"]')?.value;
                    const apellidos = item.querySelector('[name^="integrantes["][name$="[apellidos]"]')?.value;
                    if (dni && nombres && apellidos) {
                        integrantes.push({ dni, nombres, apellidos });
                    }
                });
                wizardData.integrantes = integrantes;
            }
            
            const formData = new FormData(currentForm);
            
            // Validar paso actual antes de avanzar
            const errores = validarPaso(wizardCurrentStep, formData);
            console.log('Errores de validación:', errores);
            
            if (errores.length > 0) {
                // Mostrar errores
                const errorContainer = document.querySelector('#wizard-errors') || document.createElement('div');
                errorContainer.id = 'wizard-errors';
                errorContainer.className = 'alert alert-danger mb-3';
                errorContainer.innerHTML = `
                    <strong>Errores de validación:</strong>
                    <ul class="mb-0">
                        ${errores.map(e => `<li>${e}</li>`).join('')}
                    </ul>`;
                
                if (!document.querySelector('#wizard-errors')) {
                    currentForm.prepend(errorContainer);
                } else {
                    document.querySelector('#wizard-errors').innerHTML = errorContainer.innerHTML;
                }
                return false;
            }
            
            // Guardar datos del paso actual en memoria
            guardarPasoActual(wizardCurrentStep, currentForm);
            console.log('Datos guardados para paso', wizardCurrentStep, ':', wizardData);
            
            // Limpiar errores
            const errorContainer = document.querySelector('#wizard-errors');
            if (errorContainer) {
                errorContainer.classList.add('d-none');
                errorContainer.innerHTML = '';
            }
            
            // Actualizar paso actual
            const pasoAnterior = wizardCurrentStep;
            wizardCurrentStep = siguientePaso;
            
            console.log('Cambiando de paso:', { de: pasoAnterior, a: siguientePaso });
            
            // Mostrar el paso correspondiente
            document.querySelectorAll('.wizard-paso').forEach(step => {
                step.classList.add('d-none');
            });
            document.querySelector(`#paso-${wizardCurrentStep}`)?.classList.remove('d-none');

            // Re-inicializar autocompletado de DNI asesor si estamos en el paso Proyecto
            if(wizardCurrentStep === 'proyecto' && typeof inicializarDniAsesorWizard === 'function') {
                inicializarDniAsesorWizard();
            }
            
            // Actualizar indicadores de progreso
            document.querySelectorAll('.wizard-step').forEach((step, index) => {
                if (index < wizardSteps.indexOf(wizardCurrentStep)) {
                    step.classList.add('completed');
                    step.classList.remove('active');
                } else if (index === wizardSteps.indexOf(wizardCurrentStep)) {
                    step.classList.add('active');
                    step.classList.remove('completed');
                } else {
                    step.classList.remove('active', 'completed');
                }
            });
            
            // Mostrar/ocultar botones de navegación según el paso actual
            const btnAnterior = document.querySelector('.wizard-btn-anterior');
            const btnSiguiente = document.querySelector('.wizard-btn-siguiente');
            const btnGuardar = document.querySelector('.wizard-btn-guardar');
            
            if (wizardCurrentStep === 'proyecto') {
                if (btnAnterior) btnAnterior.style.display = 'none';
                if (btnSiguiente) btnSiguiente.style.display = 'inline-block';
                if (btnGuardar) btnGuardar.style.display = 'none';
            } else if (wizardCurrentStep === 'integrantes') {
                if (btnAnterior) btnAnterior.style.display = 'inline-block';
                if (btnSiguiente) btnSiguiente.style.display = 'none';
                if (btnGuardar) btnGuardar.style.display = 'inline-block';
            } else {
                if (btnAnterior) btnAnterior.style.display = 'inline-block';
                if (btnSiguiente) btnSiguiente.style.display = 'inline-block';
                if (btnGuardar) btnGuardar.style.display = 'none';
            }
            
            return true;
        }
        
        function wizardGuardarProyecto(event) {
            // Prevenir el comportamiento por defecto del formulario
            if (event) event.preventDefault();
            
            console.log('Iniciando guardado del proyecto...');
            
            // Obtener el formulario correcto
            const currentForm = document.querySelector('#wizard-form');
            if (!currentForm) {
                console.error('No se encontró el formulario del wizard');
                alert('Error: No se pudo encontrar el formulario. Por favor, recargue la página.');
                return false;
            }
            
            // Actualizar wizardData con los datos del último paso
            guardarPasoActual(wizardCurrentStep, currentForm);
            
            console.log('Datos a guardar:', wizardData);
            
            // Validar todos los pasos
            const errores = [];
            Object.keys(window.wizardConfig).forEach(paso => {
                const pasoErrores = validarPaso(paso, new FormData());
                if (pasoErrores && pasoErrores.length > 0) {
                    errores.push(...pasoErrores);
                }
            });
            
            if (errores.length > 0) {
                // Mostrar errores
                const errorContainer = document.querySelector('#wizard-errors') || document.createElement('div');
                errorContainer.id = 'wizard-errors';
                errorContainer.className = 'alert alert-danger mb-3';
                errorContainer.innerHTML = `
                    <strong>Errores de validación en el paso actual:</strong>
                    <ul class="mb-0">
                        ${errores.map(e => `<li>${e}</li>`).join('')}
                    </ul>`;
                
                if (!document.querySelector('#wizard-errors')) {
                    currentForm.prepend(errorContainer);
                } else {
                    document.querySelector('#wizard-errors').innerHTML = errorContainer.innerHTML;
                }
                return false;
            }
            
            // Guardar datos del paso actual en memoria
            guardarPasoActual(wizardCurrentStep, currentForm);
            
            // Validar que todos los pasos estén completos
            const pasosCompletos = ['proyecto', 'vinculacion', 'integrantes'].every(paso => {
                const config = wizardConfig[paso];
                const data = wizardData[paso];
                return config.required.every(field => {
                    const value = data[field];
                    return value !== undefined && value !== null && value !== '' && 
                          (Array.isArray(value) ? value.length > 0 : true);
                });
            });
            
            if (!pasosCompletos) {
                alert('Por favor complete todos los pasos del formulario antes de guardar');
                return;
            }
            
            const btn = document.querySelector('.wizard-btn-guardar');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Guardando...';
            }

            // Crear payload con todos los datos
            const payload = {
                ...wizardData.proyecto,
                vinculacion: wizardData.vinculacion,
                integrantes: wizardData.integrantes
            };

            // Mostrar confirmación antes de guardar
            if (!confirm('¿Está seguro de guardar el proyecto? No podrá modificar esta información después.')) {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = 'Guardar <i class="fas fa-save"></i>';
                }
                return;
            }

            fetch(wizardProyectoId ? `/wizard/${wizardProyectoId}` : '/wizard', {
                method: wizardProyectoId ? 'PUT' : 'POST',
                body: JSON.stringify(payload),
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(async response => {
                const data = await response.json();
                if (!response.ok) {
                    let errorMessage = 'Error del servidor';
                    if (data.errors) {
                        // Mostrar todos los errores de validación
                        errorMessage = Object.values(data.errors).flat().join('\n');
                    } else if (data.message) {
                        errorMessage = data.message;
                    }
                    throw new Error(errorMessage);
                }
                return data;
            })
            .then(data => {
                if (data.success) {
                    // Mostrar mensaje de éxito y redirigir
                    alert('Proyecto guardado exitosamente');
                    window.location.href = data.redirect || '/dashboard';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const errorContainer = document.querySelector('#wizard-errors') || 
                                     document.createElement('div');
                errorContainer.id = 'wizard-errors';
                errorContainer.className = 'alert alert-danger mt-3';
                errorContainer.innerHTML = `<strong>Error al guardar:</strong> ${error.message}`;
                
                const form = document.querySelector('#wizard-form');
                if (form && !form.contains(errorContainer)) {
                    form.prepend(errorContainer);
                }
                
                // Hacer scroll al principio del formulario para mostrar el error
                window.scrollTo({ top: 0, behavior: 'smooth' });
            })
            .finally(() => {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = 'Guardar <i class="fas fa-save"></i>';
                }
            });
        }
        
        // ===== DOCENTE AUTOCOMPLETE POR DNI =====
        function buscarDocentePorDNI(dni) {
            const nombreInput = document.getElementById('nombre_docente');
            if (!dni || dni.length !== 8 || isNaN(dni)) {
                if (nombreInput) nombreInput.value = '';
                return;
            }
            fetch(`/api/persona/buscar?dni=${dni}`)
                .then(res => res.json())
                .then(data => {
                    if (data && (data.success || data.nombre_completo)) {
                        nombreInput.value = data.nombre_completo || data.nombre || '';
                    } else {
                        nombreInput.value = '';
                    }
                })
                .catch(() => {
                    if (nombreInput) nombreInput.value = '';
                });
        }
        
        // Asignar funciones al objeto window para acceso global
        window.nuevoProyecto = nuevoProyecto;
        window.editarProyecto = editarProyecto;
        window.verProyecto = verProyecto;
        window.wizardAnterior = wizardAnterior;
        window.wizardMostrarPasoVinculacion = wizardMostrarPasoVinculacion;
        window.buscarDocentePorDNI = buscarDocentePorDNI;
        // ===== END WIZARD DASHBOARD =====
    // Limpieza de consola en desarrollo
    if (window.location.hostname === '127.0.0.1' || window.location.hostname === 'localhost') {
        console.clear();
    }
    </script>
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
</body>
</html>