<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario - DITT</title>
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
            max-width: 800px;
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

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .form-card {
            background: white;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group-full {
            grid-column: 1 / -1;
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

        .alert {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid #e2e8f0;
        }

        .required {
            color: #ef4444;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .header-content {
                flex-direction: column;
                gap: 16px;
                align-items: flex-start;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                <ul style="margin: 0; list-style: none;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div>
                    <h1 class="page-title">Crear Usuario</h1>
                    <p class="page-subtitle">Agrega un nuevo usuario al sistema</p>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="form-card">
            <form method="POST" action="{{ route('admin.usuarios.store') }}">
                @csrf
                
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Username <span class="required">*</span></label>
                        <input type="text" 
                               name="username" 
                               class="form-input" 
                               placeholder="Ingresa el username"
                               value="{{ old('username') }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">ID Persona (Opcional)</label>
                        <input type="number" 
                               name="id_persona" 
                               class="form-input" 
                               placeholder="ID de persona asociada"
                               value="{{ old('id_persona') }}">
                        <small style="color: #64748b; font-size: 12px;">Debe existir en la tabla persona</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Contraseña <span class="required">*</span></label>
                        <input type="password" 
                               name="password" 
                               class="form-input" 
                               placeholder="Ingresa la contraseña"
                               required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Confirmar Contraseña <span class="required">*</span></label>
                        <input type="password" 
                               name="password_confirmation" 
                               class="form-input" 
                               placeholder="Confirma la contraseña"
                               required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Rol Usuario</label>
                        <input type="number" 
                               name="id_rol_usuario" 
                               class="form-input" 
                               placeholder="ID del rol (opcional)"
                               value="{{ old('id_rol_usuario', 1) }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Estado <span class="required">*</span></label>
                        <select name="estado" class="form-select" required>
                            <option value="">Seleccionar estado</option>
                            <option value="1" {{ old('estado') == '1' ? 'selected' : '' }}>Activo</option>
                            <option value="0" {{ old('estado') == '0' ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Cancelar
                    </a>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Crear Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>