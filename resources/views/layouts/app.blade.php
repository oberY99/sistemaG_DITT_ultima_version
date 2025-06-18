
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sistema DITT</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Bootstrap 4 solo para paginación y componentes -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-+YQ4/1Q8G8Jp6MB+6t7O1Jv4lN6E9e9Tt3c6Hq6p3z6t8j4a5Q5F5F5F5F5F5F5F" crossorigin="anonymous">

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
                <a href="#" class="nav-link" onclick="toggleSubmenu(event, 'usuarios-submenu')">
                    <div class="nav-link-content">
                        <i class="fas fa-users-cog nav-icon"></i>
                        Gestión de Personas
                    </div>
                    <i class="fas fa-chevron-down chevron"></i>
                </a>

                <div class="nav-submenu" id="usuarios-submenu">
                    <a href="#" class="submenu-item" onclick="navegarA('usuarios-crear')">
                        <i class="fas fa-user-shield"></i>
                        Usuarios
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('usuarios-listar')">
                        <i class="fas fa-address-book"></i>
                        Personas
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('usuarios-permisos')">
                        <i class="fas fa-graduation-cap"></i>
                        Estudiantes
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('usuarios-docentes')">
                        <i class="fas fa-chalkboard-teacher"></i>
                        Docentes
                    </a>
                </div>
            </div>

            <!-- 🚀 GESTIÓN DE PROYECTOS -->
            <div class="nav-item has-submenu">
                <a href="#" class="nav-link" onclick="toggleSubmenu(event, 'proyectos-submenu')">
                    <div class="nav-link-content">
                        <i class="fas fa-project-diagram nav-icon"></i>
                        Gestión de Proyectos
                    </div>
                    <i class="fas fa-chevron-down chevron"></i>
                </a>

                <div class="nav-submenu" id="proyectos-submenu">
                    <a href="#" class="submenu-item" onclick="navegarA('proyectos-configurar')">
                        <i class="fas fa-cogs"></i>
                        Listado y Consultas
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('proyectos-crear')">
                        <i class="fas fa-plus-circle"></i>
                        Registro  y Configuración
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('proyectos-listar')">
                        <i class="fas fa-folder-open"></i>
                        Equipos y Participantes
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('proyectos-configurar')">
                        <i class="fas fa-cogs"></i>
                        Prosupuesto y Recursos
                    </a>
                </div>
            </div>

            <!-- 💡 INNOVACIÓN -->
            <div class="nav-item has-submenu">
                <a href="#" class="nav-link" onclick="toggleSubmenu(event, 'innovacion-submenu')">
                    <div class="nav-link-content">
                        <i class="fas fa-lightbulb nav-icon"></i>
                        Innovación
                    </div>
                    <i class="fas fa-chevron-down chevron"></i>
                </a>

                <div class="nav-submenu" id="innovacion-submenu">
                    <a href="#" class="submenu-item" onclick="navegarA('proyectos-innovacion')">
                        <i class="fas fa-rocket"></i>
                        Proyectos de Innovación
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('semilleros-innovacion')">
                        <i class="fas fa-seedling"></i>
                        Semilleros de Innovación
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('concursos-postulaciones')">
                        <i class="fas fa-trophy"></i>
                        Concursos y Postulaciones
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('eventos-innovacion')">
                        <i class="fas fa-calendar-alt"></i>
                        Eventos
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('proyectos-ihub')">
                        <i class="fas fa-flask"></i>
                        Proyectos iHub
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('ihub-asesorias')">
                        <i class="fas fa-user-tie"></i>
                        iHub Asesorías
                    </a>
                </div>
            </div>

            <!-- 📜 PROPIEDAD INTELECTUAL -->
            <div class="nav-item has-submenu">
                <a href="#" class="nav-link" onclick="toggleSubmenu(event, 'propiedad-submenu')">
                    <div class="nav-link-content">
                        <i class="fas fa-copyright nav-icon"></i>
                        Propiedad Intelectual
                    </div>
                    <i class="fas fa-chevron-down chevron"></i>
                </a>

                <div class="nav-submenu" id="propiedad-submenu">
                    <a href="#" class="submenu-item" onclick="navegarA('registros-indecopi')">
                        <i class="fas fa-stamp"></i>
                        Solicitudes y Registro de patentes
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('solicitudes-patentes')">
                        <i class="fas fa-file-signature"></i>
                        Seguimiento de pagos indicopi
                    </a>
                      <a href="#" class="submenu-item" onclick="navegarA('solicitudes-patentes')">
                        <i class="fas fa-file-signature"></i>
                        Seguimiento y Acciones
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('alertas-vencimientos')">
                        <i class="fas fa-exclamation-triangle"></i>
                        Alertas y Vencimientos
                    </a>
                </div>
            </div>

            <!-- 🔄 TRANSFERENCIA -->
            <div class="nav-item has-submenu">
                <a href="#" class="nav-link" onclick="toggleSubmenu(event, 'transferencia-submenu')">
                    <div class="nav-link-content">
                        <i class="fas fa-exchange-alt nav-icon"></i>
                        Transferencia
                    </div>
                    <i class="fas fa-chevron-down chevron"></i>
                </a>

                <div class="nav-submenu" id="transferencia-submenu">
                    <a href="#" class="submenu-item" onclick="navegarA('transferencia-tecnologica')">
                        <i class="fas fa-share-alt"></i>
                        Transferencia Tecnológica
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('spin-offs')">
                        <i class="fas fa-industry"></i>
                        Spin-offs
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('nivel-trl')">
                        <i class="fas fa-chart-line"></i>
                        Nivel TRL
                    </a>
                </div>
            </div>


            <!-- 🏛️ EVENTOS -->
            <div class="nav-item has-submenu">
                <a href="#" class="nav-link" onclick="toggleSubmenu(event, 'vinculacion-submenu')">
                    <div class="nav-link-content">
                        <i class="fas fa-handshake nav-icon"></i>
                        Gestión de eventos
                    </div>
                    <i class="fas fa-chevron-down chevron"></i>
                </a>

                <div class="nav-submenu" id="vinculacion-submenu">
                    <a href="#" class="submenu-item" onclick="navegarA('instituciones')">
                        <i class="fas fa-university"></i>
                        Eventos
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('convenios')">
                        <i class="fas fa-file-contract"></i>
                        Proyectos eventos
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('colaboraciones')">
                        <i class="fas fa-users"></i>
                        Participantes
                    </a>
                </div>
            </div>

             <!-- 🏛️ EGESTION ADMNISTRATIVA -->
            <div class="nav-item has-submenu">
                <a href="#" class="nav-link" onclick="toggleSubmenu(event, 'vinculacion-submenu')">
                    <div class="nav-link-content">
                        <i class="fas fa-handshake nav-icon"></i>
                        Gestión admnistrativa
                    </div>
                    <i class="fas fa-chevron-down chevron"></i>
                </a>

                <div class="nav-submenu" id="vinculacion-submenu">
                    <a href="#" class="submenu-item" onclick="navegarA('instituciones')">
                        <i class="fas fa-university"></i>
                        Gestiones administrativa
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('convenios')">
                        <i class="fas fa-file-contract"></i>
                        Oficinas
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('colaboraciones')">
                        <i class="fas fa-users"></i>
                        Unidades Academicas
                    </a>
                </div>
            </div>

            <!-- 🏛️ VINCULACIÓN Y COLABORACIONES -->
            <div class="nav-item has-submenu">
                <a href="#" class="nav-link" onclick="toggleSubmenu(event, 'vinculacion-submenu')">
                    <div class="nav-link-content">
                        <i class="fas fa-handshake nav-icon"></i>
                        Vinculación y Colaboraciones
                    </div>
                    <i class="fas fa-chevron-down chevron"></i>
                </a>

                <div class="nav-submenu" id="vinculacion-submenu">
                    <a href="#" class="submenu-item" onclick="navegarA('instituciones')">
                        <i class="fas fa-university"></i>
                        Instituciones
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('convenios')">
                        <i class="fas fa-file-contract"></i>
                        Convenios
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('colaboraciones')">
                        <i class="fas fa-users"></i>
                        Colaboraciones
                    </a>
                </div>
            </div>

            <!-- 📋 GESTIÓN DE EVALUACIÓN -->
            <div class="nav-item has-submenu">
                <a href="#" class="nav-link" onclick="toggleSubmenu(event, 'evaluacion-submenu')">
                    <div class="nav-link-content">
                        <i class="fas fa-clipboard-check nav-icon"></i>
                        Evaluación y Seguimiento
                    </div>
                    <i class="fas fa-chevron-down chevron"></i>
                </a>

                <div class="nav-submenu" id="evaluacion-submenu">
                    <a href="#" class="submenu-item" onclick="navegarA('crear-evaluacion')">
                        <i class="fas fa-clipboard-list"></i>
                        Crear Evaluación
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('ver-resultados')">
                        <i class="fas fa-chart-pie"></i>
                        Ver Resultados
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('criterios-evaluacion')">
                        <i class="fas fa-poll"></i>
                        Criterios de Evaluación
                    </a>
                </div>
            </div>

            <!-- 📊 GESTIÓN DE INDICADORES Y KPIs -->
            <div class="nav-item has-submenu">
                <a href="#" class="nav-link" onclick="toggleSubmenu(event, 'indicadores-submenu')">
                    <div class="nav-link-content">
                        <i class="fas fa-chart-bar nav-icon"></i>
                        Indicadores y KPIs
                    </div>
                    <i class="fas fa-chevron-down chevron"></i>
                </a>

                <div class="nav-submenu" id="indicadores-submenu">
                    <a href="#" class="submenu-item" onclick="navegarA('crear-indicadores')">
                        <i class="fas fa-plus-square"></i>
                        Crear Indicadores
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('metas-anuales')">
                        <i class="fas fa-bullseye"></i>
                        Metas Anuales
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('frecuencia-medicion')">
                        <i class="fas fa-clock"></i>
                        Frecuencia de Medición
                    </a>
                    <a href="#" class="submenu-item" onclick="navegarA('cumplimiento-metas')">
                        <i class="fas fa-percentage"></i>
                        Cumplimiento de Metas
                    </a>
                </div>
            </div>

            <!-- 📈 REPORTES Y ANALYTICS -->
            <div class="nav-item">
                <a href="#" class="nav-link" onclick="navegarA('reportes-analytics')">
                    <div class="nav-link-content">
                        <i class="fas fa-chart-area nav-icon"></i>
                        Reportes y Analytics
                    </div>
                </a>
            </div>
        </nav>
    </div>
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
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-user"></i>
                            Perfil
                        </a>
                        <a href="#" class="dropdown-item">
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
                // 🔥 AGREGADO: Proyectos de Innovación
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

            // 🚀 CARGAR ESPECÍFICO PARA PROYECTOS DE INNOVACIÓN - AGREGADO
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
            }
            // 🚀 CARGAR ESPECÍFICO PARA LISTA DE PROYECTOS
            else if (seccion === 'proyectos-listar') {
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

        // Debug al cargar págin
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Sistema DITT con submenus desplegables cargado correctamente');
        });
    </script>
<script>
// ===== WIZARD DASHBOARD =====
let wizardProyectoId = null;
function nuevoProyecto() {
    wizardProyectoId = null;
    fetch('/dashboard-form-proyecto')
        .then(response => response.text())
        .then(html => {
            abrirModal('Nuevo Proyecto', `<div id='wizardPaso1'>${html}</div>`);
            agregarWizardBotonSiguiente(false);
        });
}
function agregarWizardBotonSiguiente(esEdicion = false) {
    const form = document.getElementById('formProyecto');
    if (!form) return;
    let btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'btn btn-primary';
    btn.innerHTML = "Siguiente <i class='fas fa-arrow-right'></i>";
    btn.style = 'margin-top:20px;float:right;';
    btn.onclick = function() { wizardGuardarProyecto(form, esEdicion); };
    form.appendChild(btn);
    // Oculta el botón submit nativo si existe
    const submit = form.querySelector('[type=submit]');
    if(submit) submit.style.display = 'none';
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
function wizardMostrarPasoVinculacion(esEdicion = false) {
    fetch('/dashboard-form-vinculacion?proyecto_id='+wizardProyectoId)
        .then(response => response.text())
        .then(html => {
            document.getElementById('modalBody').innerHTML = `<div id='wizardPaso2'>${html}</div>`;
        });
}
function wizardAnterior() {
    fetch('/dashboard-form-proyecto/'+wizardProyectoId)
        .then(response => response.text())
        .then(html => {
            document.getElementById('modalBody').innerHTML = `<div id='wizardPaso1'>${html}</div>`;
            agregarWizardBotonSiquiente(true);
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
    form.querySelectorAll('.invalid-feedback').forEach(e => e.textContent = '');
    form.querySelectorAll('.is-invalid').forEach(e => e.classList.remove('is-invalid'));
    const btn = form.querySelector('button[type=button]');
    if(btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Guardando...';
    }
    // --- NUEVO FLUJO WIZARD ---
window.wizardData = window.wizardData || { proyecto: {}, vinculacion: {} };

// Validación simple por paso (puedes extenderla)
function validarProyecto(data) {
    let errors = {};
    if (!data.titulo || data.titulo.length < 3) errors.titulo = 'Título requerido (mín. 3 caracteres)';
    if (!data.descripcion) errors.descripcion = 'Descripción requerida';
    if (!data.id_escuela) errors.id_escuela = 'Escuela requerida';
    if (!data.nombre_docente) errors.nombre_docente = 'Docente responsable requerido';
    if (!data.dni_docente) errors.dni_docente = 'DNI docente requerido';
    if (!data.fecha_inicio) errors.fecha_inicio = 'Fecha de inicio requerida';
    return errors;
}
function validarVinculacion(data) {
    let errors = {};
    if (!data.oer) errors.oer = 'Selecciona al menos un OER';
    if (!data.aer) errors.aer = 'Selecciona al menos un AER';
    if (!data.ods) errors.ods = 'Selecciona al menos un ODS';
    // Validación de instituciones (puedes extender)
    return errors;
}

// Mostrar errores en el paso actual
function mostrarErroresPaso(errors, form) {
    form.querySelectorAll('.is-invalid').forEach(e => e.classList.remove('is-invalid'));
    for (const campo in errors) {
        const input = form.querySelector(`[name="${campo}"]`);
        if (input) {
            input.classList.add('is-invalid');
            let feedback = input.parentNode.querySelector('.invalid-feedback');
            if (!feedback) {
                feedback = document.createElement('div');
                feedback.className = 'invalid-feedback';
                input.parentNode.appendChild(feedback);
            }
            feedback.innerText = errors[campo];
        }
    }
}

// Al guardar el paso proyecto:
function guardarPasoProyecto(form) {
    const fd = new FormData(form);
    const data = Object.fromEntries(fd.entries());
    const errors = validarProyecto(data);
    if (Object.keys(errors).length > 0) {
        mostrarErroresPaso(errors, form);
        return false;
    }
    wizardData.proyecto = data;
    mostrarPaso('vinculacion');
}

// Al guardar el paso vinculacion:
function guardarPasoVinculacion(form) {
    const fd = new FormData(form);
    const data = Object.fromEntries(fd.entries());
    const errors = validarVinculacion(data);
    if (Object.keys(errors).length > 0) {
        mostrarErroresPaso(errors, form);
        return false;
    }
    wizardData.vinculacion = data;
    mostrarPaso('resumen');
    renderResumenWizard();
}

// Renderiza resumen antes de enviar
function renderResumenWizard() {
    const resumenDiv = document.getElementById('wizardResumen');
    if (!resumenDiv) return;
    resumenDiv.innerHTML = `
        <h5>Resumen del Proyecto</h5>
        <b>Título:</b> ${wizardData.proyecto.titulo || ''}<br>
        <b>Descripción:</b> ${wizardData.proyecto.descripcion || ''}<br>
        <b>Escuela:</b> ${wizardData.proyecto.id_escuela || ''}<br>
        <b>Docente:</b> ${wizardData.proyecto.nombre_docente || ''} (${wizardData.proyecto.dni_docente || ''})<br>
        <b>Fecha Inicio:</b> ${wizardData.proyecto.fecha_inicio || ''}<br>
        <b>OER:</b> ${wizardData.vinculacion.oer || ''}<br>
        <b>AER:</b> ${wizardData.vinculacion.aer || ''}<br>
        <b>ODS:</b> ${wizardData.vinculacion.ods || ''}<br>
        <button type="button" class="btn btn-secondary" onclick="mostrarPaso('proyecto')">Editar Proyecto</button>
        <button type="button" class="btn btn-secondary" onclick="mostrarPaso('vinculacion')">Editar Vinculación</button>
        <button type="button" class="btn btn-primary" onclick="finalizarWizard()">Finalizar y Registrar</button>
    `;
}

// Al finalizar el wizard:
function finalizarWizard() {
    fetch('/proyectos-wizard', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(wizardData),
        credentials: 'same-origin'
    })
    .then(async res => {
        if (res.status === 422) {
            const errors = await res.json();
            mostrarErroresValidacionWizard(errors.errors);
            throw new Error('Errores de validación');
        }
        if (!res.ok) throw new Error('Error al guardar proyecto');
        return res.json();
    })
    .then(data => {
        // Wizard finalizado, muestra mensaje de éxito o redirige
        alert('¡Proyecto registrado con éxito!');
        location.reload();
    });
}
// --- FIN NUEVO FLUJO ---
        wizardMostrarPasoVinculacion(esEdicion);
    })
    .catch(e => {
        if(!form.querySelector('.alert-danger')){
            const alert = document.createElement('div');
            alert.className = 'alert alert-danger';
            alert.innerHTML = 'Ocurrió un error al guardar el proyecto.';
            form.prepend(alert);
        }
    })
    .finally(() => {
        if(btn) {
            btn.disabled = false;
            btn.innerHTML = "Siguiente <i class='fas fa-arrow-right'></i>";
        }
    });
}
function actualizarTabla() {
    location.reload();
}
window.nuevoProyecto = nuevoProyecto;
window.editarProyecto = editarProyecto;
window.verProyecto = verProyecto;
window.wizardAnterior = wizardAnterior;
window.wizardMostrarPasoVinculacion = wizardMostrarPasoVinculacion;
// ===== END WIZARD DASHBOARD =====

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
window.buscarDocentePorDNI = buscarDocentePorDNI;
// ===== FIN DOCENTE AUTOCOMPLETE =====
</script>
</body>
</html>
