<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($titulo) ? $titulo : 'Reporte Personalizado' }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            color: #333;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            margin: 0 auto;
            padding: 10px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }
        .titulo {
            font-size: 20px;
            font-weight: bold;
            color: #1F4E78;
            margin: 0;
            padding: 0;
        }
        .subtitulo {
            font-size: 14px;
            color: #666;
            margin: 5px 0;
            font-style: italic;
        }
        .info {
            font-size: 12px;
            margin-bottom: 20px;
            color: #666;
        }
        .info div {
            margin-bottom: 3px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 12px;
        }
        table th {
            background-color: #4472C4;
            color: white;
            text-align: left;
            padding: 8px;
            font-size: 12px;
            border: 1px solid #ddd;
        }
        table td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .footer {
            font-size: 10px;
            color: #666;
            margin-top: 30px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            text-align: center;
        }
        @page {
            margin: 1cm;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="titulo">{{ isset($titulo) ? $titulo : 'Reporte Personalizado' }}</h1>
            @if(isset($subtitulo))
                <p class="subtitulo">{{ $subtitulo }}</p>
            @endif
        </div>
        
        <div class="info">
            <div><strong>Fecha generación:</strong> {{ now()->format('d/m/Y H:i:s') }}</div>
            @if(isset($usuario))
                <div><strong>Generado por:</strong> {{ $usuario }}</div>
            @endif
            @if(isset($filtros) && count($filtros) > 0)
                <div>
                    <strong>Filtros aplicados:</strong>
                    @foreach($filtros as $index => $filtro)
                        {{ $index > 0 ? ', ' : '' }}{{ $filtro['campo'] }} {{ $filtro['operador'] }} {{ $filtro['valor'] }}
                    @endforeach
                </div>
            @endif
        </div>
        
        <table>
            <thead>
                <tr>
                    @foreach($columnas as $columna)
                        <th>{{ $columna }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @if(isset($datos) && count($datos) > 0)
                    @foreach($datos as $fila)
                        <tr>
                            @if(isset($columnas_keys) && is_array($columnas_keys))
                                @foreach($columnas_keys as $columna)
                                    <td>{{ is_array($fila) ? ($fila[$columna] ?? '') : ($fila->$columna ?? '') }}</td>
                                @endforeach
                            @else
                                @foreach($columnas as $key => $label)
                                    <td>{{ is_array($fila) ? ($fila[$key] ?? '') : ($fila->$key ?? '') }}</td>
                                @endforeach
                            @endif
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="{{ count($columnas) }}" style="text-align: center;">No hay datos para mostrar</td>
                    </tr>
                @endif
            </tbody>
        </table>
        
        <div class="footer">
            <p>Sistema de Gestión - {{ now()->format('d/m/Y') }}</p>
        </div>
    </div>
</body>
</html>
