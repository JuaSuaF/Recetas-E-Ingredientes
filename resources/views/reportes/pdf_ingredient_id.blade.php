<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ingrediente #{{ $ingredient->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; margin: 30px; color: #333; }
        h1 { text-align: center; color: #2c3e50; font-size: 18px; margin-bottom: 4px; }
        .fecha { text-align: right; font-size: 11px; color: #666; margin-bottom: 20px; }
        .dato { margin-bottom: 10px; }
        .dato label { font-weight: bold; display: inline-block; width: 160px; }
    </style>
</head>
<body>
    <h1>Detalle de Ingrediente</h1>
    <p class="fecha">Fecha de generación: {{ $fecha }}</p>

    <div class="dato"><label>ID:</label> {{ $ingredient->id }}</div>
    <div class="dato"><label>Nombre:</label> {{ $ingredient->name }}</div>
    <div class="dato"><label>Descripción:</label> {{ $ingredient->description }}</div>
    <div class="dato"><label>Unidad de medida:</label> {{ $ingredient->unit }}</div>
    <div class="dato"><label>Estado:</label> {{ $ingredient->status ? 'Activo' : 'Inactivo' }}</div>
    <div class="dato"><label>Fecha registro:</label> {{ $ingredient->created_at->format('d/m/Y') }}</div>
</body>
</html>
