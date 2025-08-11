<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - DITT</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: white;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .page-subtitle {
            color: #64748b;
            font-size: 16px;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2596be, #8b5cf6);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 150, 190, 0.3);
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 12px;
        }

        .filters-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }

        .filters-grid {
            display: grid;
            grid-template-columns: 1fr 200px 120px;
            gap: 16px;
            align-items: end;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-input, .form-select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: #2596be;
            box-shadow: 0 0 0 3px rgba(37, 150, 190, 0.1);
        }

        .table-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
        }

        .table th {
            background: #f8fafc;
            font-weight: 600;
            color: #374151;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table tr:hover {
            background: #f8fafc;
        }

        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-success {
            background: #dcfce7;
            color: #166534;
        }

        .badge-danger {
            background: #fef2f2;
            color: #dc2626;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .alert {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .pagination {
            display: flex;
            justify-content: center;
            padding: 20px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2596be, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            margin-right: 12px;
        }

        .user-info {
            display: flex;
            align-items: center;
        }

        .user-details {
            flex: 1;
        }

        .user-name {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 2px;
        }

        .user-email {
            font-size: 12px;
            color: #64748b;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #64748b;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .back-btn {
            background: #6b7280;
            color: white;
            margin-right: 12px;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stats-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            text-align: center;
        }

        .stats-number {
            font-size: 24px;
            font-weight: 700;
            color: #2596be;
        }

        .stats-label {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            margin-top: 4px;
        }

        @media (max-width: 768px) {
            .filters-grid {
                grid-template-columns: 1fr;
            }
            
            .header-content {
                flex-direction: column;
                gap: 16px;
                align-items: flex-start;
            }
            
            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Alert Messages -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div>
                    <h1 class="page-title">Gestión de Usuarios</h1>
                    <p class="page-subtitle">Administra los usuarios del sistema DITT</p>
                </div>
                <div>
                    <a href="{{ route('dashboard') }}" class="btn back-btn">
                        <i class="fas fa-arrow-left"></i>
                        Volver
                    </a>
                    <a href="{{ route('admin.usuarios.create') }}" class="btn btn-success rounded-pill px-4 py-2 shadow-sm">
                        <i class="fas fa-plus me-2"></i>
                        NUEVO USUARIO
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="stats-row">
            <div class="stats-card">
                <div class="stats-number">{{ $usuarios->total() }}</div>
                <div class="stats-label">Total Usuarios</div>
            </div>
            <div class="stats-card">
                <div class="stats-number">{{ $usuarios->where('estado', true)->count() }}</div>
                <div class="stats-label">Activos</div>
            </div>
            <div class="stats-card">
                <div class="stats-number">{{ $usuarios->where('estado', false)->count() }}</div>
                <div class="stats-label">Inactivos</div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters-card">
            <form method="GET" action="{{ route('admin.usuarios.index') }}">
                <div class="filters-grid">
                    <div class="form-group">
                        <label class="form-label">Buscar Usuario</label>
                        <input type="text" name="search" class="form-input" 
                               placeholder="Buscar por username..."
                               value="{{ request('search') }}">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="">Todos</option>
                            <option value="1" {{ request('estado') == '1' ? 'selected' : '' }}>Activos</option>
                            <option value="0" {{ request('estado') == '0' ? 'selected' : '' }}>Inactivos</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                        Buscar
                    </button>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="table-card">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Persona Asociada</th>
                        <th>Estado</th>
                        <th>Último Acceso</th>
                        <th>Fecha Creación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                        <tr>
                            <td>
                                <strong>#{{ $usuario->id_usuario }}</strong>
                            </td>
                            <td>
                                <div class="user-info">
                                    <div class="avatar">
                                        {{ strtoupper(substr($usuario->username, 0, 2)) }}
                                    </div>
                                    <div class="user-details">
                                        <div class="user-name">{{ $usuario->username }}</div>
                                        <div class="user-email">
                                            @if($usuario->persona)
                                                {{ $usuario->persona->correo ?? 'Sin email' }}
                                            @else
                                                Sin persona asociada
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($usuario->persona)
                                    <strong>{{ $usuario->persona->nombres }} {{ $usuario->persona->apellidos }}</strong><br>
                                    <small>ID: {{ $usuario->id_persona }}</small>
                                @else
                                    <span style="color: #94a3b8;">Sin persona asociada</span>
                                @endif
                            </td>
                            <td>
                                @if($usuario->estado)
                                    <span class="badge badge-success">
                                        <i class="fas fa-check"></i> Activo
                                    </span>
                                @else
                                    <span class="badge badge-danger">
                                        <i class="fas fa-times"></i> Inactivo
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($usuario->ultimo_acceso)
                                    {{ \Carbon\Carbon::parse($usuario->ultimo_acceso)->format('d/m/Y H:i') }}
                                @else
                                    <span style="color: #94a3b8;">Nunca</span>
                                @endif
                            </td>
                            <td>
                                @if($usuario->fecha_creacion)
                                    {{ \Carbon\Carbon::parse($usuario->fecha_creacion)->format('d/m/Y') }}
                                @else
                                    {{ \Carbon\Carbon::parse($usuario->created_at)->format('d/m/Y') }}
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.usuarios.show', $usuario->id_usuario) }}" 
                                       class="btn btn-primary btn-sm" title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.usuarios.edit', $usuario->id_usuario) }}" 
                                       class="btn btn-warning btn-sm" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.usuarios.destroy', $usuario->id_usuario) }}" 
                                          method="POST" 
                                          style="display: inline-block;"
                                          onsubmit="return confirm('¿Estás seguro de eliminar este usuario?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="fas fa-users"></i>
                                    <h3>No hay usuarios registrados</h3>
                                    <p>Comienza agregando tu primer usuario al sistema.</p>
                                    <a href="{{ route('admin.usuarios.create') }}" class="btn btn-success rounded-pill px-4" style="margin-top: 16px;">
                                        <i class="fas fa-plus me-2"></i>
                                        NUEVO USUARIO
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($usuarios->hasPages())
            <div class="pagination">
                {{ $usuarios->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</body>
</html>