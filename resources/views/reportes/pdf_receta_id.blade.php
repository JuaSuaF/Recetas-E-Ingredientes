<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Receta #{{ $recipe->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; margin: 30px; color: #333; }
        h1 { text-align: center; color: #2c3e50; font-size: 18px; margin-bottom: 4px; }
        .fecha { text-align: right; font-size: 11px; color: #666; margin-bottom: 20px; }
        .dato { margin-bottom: 10px; }
        .dato label { font-weight: bold; display: inline-block; width: 160px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th { background: #2c3e50; color: #fff; padding: 7px; text-align: left; font-size: 12px; }
        td { border: 1px solid #ccc; padding: 7px; font-size: 12px; }
        tr:nth-child(even) { background: #f5f5f5; }
    </style>
</head>
<body>
    <h1>Detalle de Receta</h1>
    <p class="fecha">Fecha de generación: {{ $fecha }}</p>

    <div class="dato"><label>ID:</label> {{ $recipe->id }}</div>
    <div class="dato"><label>Nombre:</label> {{ $recipe->name }}</div>
    <div class="dato"><label>Descripción:</label> {{ $recipe->description }}</div>
    <div class="dato"><label>Instrucciones:</label> {{ $recipe->instructions }}</div>
    <div class="dato"><label>Tiempo preparación:</label> {{ $recipe->prep_time_minutes }} min</div>
    <div class="dato"><label>Estado:</label> {{ $recipe->status ? 'Activo' : 'Inactivo' }}</div>

    @if($recipe->ingredients->count() > 0)
    <h2 style="font-size:14px; margin-top:20px;">Ingredientes</h2>
    <table>
        <thead>
            <tr>
                <th>Ingrediente</th>
                <th>Cantidad</th>
                <th>Unidad</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recipe->ingredients as $ingredient)
            <tr>
                <td>{{ $ingredient->name }}</td>
                <td>{{ $ingredient->pivot->quantity }}</td>
                <td>{{ $ingredient->pivot->unit }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</body>
</html>
