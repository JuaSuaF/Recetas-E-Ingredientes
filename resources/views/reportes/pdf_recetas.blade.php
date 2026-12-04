<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; margin: 20px; color: #333; }
        h1 { text-align: center; color: #2c3e50; font-size: 18px; margin-bottom: 4px; }
        .fecha { text-align: right; font-size: 11px; color: #666; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #2c3e50; color: #fff; padding: 8px; text-align: left; font-size: 12px; }
        td { border: 1px solid #ccc; padding: 7px; font-size: 12px; vertical-align: top; }
        tr:nth-child(even) { background: #f5f5f5; }
        .badge-active { color: #27ae60; font-weight: bold; }
        .badge-inactive { color: #e74c3c; font-weight: bold; }
    </style>
</head>
<body>
    <h1>{{ $titulo }}</h1>
    <p class="fecha">Fecha de generación: {{ $fecha }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Tiempo (min)</th>
                <th>Ingredientes</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recipes as $recipe)
            <tr>
                <td>{{ $recipe->id }}</td>
                <td>{{ $recipe->name }}</td>
                <td>{{ $recipe->description }}</td>
                <td>{{ $recipe->prep_time_minutes }} min</td>
                <td>
                    @if($recipe->ingredients->count() > 0)
                        {{ $recipe->ingredients->pluck('name')->implode(', ') }}
                    @else
                        <em>Sin ingredientes</em>
                    @endif
                </td>
                <td class="{{ $recipe->status ? 'badge-active' : 'badge-inactive' }}">
                    {{ $recipe->status ? 'Activo' : 'Inactivo' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;">No hay recetas registradas.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
