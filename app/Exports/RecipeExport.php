<?php

namespace App\Exports;

use App\Models\Recipe;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RecipeExport implements FromArray, WithHeadings
{
    protected $recipe;

    public function __construct(Recipe $recipe)
    {
        $this->recipe = $recipe;
    }

    public function array(): array
    {
        $ingredientes = $this->recipe->ingredients->pluck('name')->implode(', ');

        return [[
            $this->recipe->id,
            $this->recipe->name,
            $this->recipe->description,
            $this->recipe->instructions,
            $this->recipe->prep_time_minutes . ' min',
            $ingredientes ?: 'Sin ingredientes',
            $this->recipe->status ? 'Activo' : 'Inactivo',
            $this->recipe->created_at->format('d/m/Y'),
        ]];
    }

    public function headings(): array
    {
        return ['ID', 'Nombre', 'Descripción', 'Instrucciones', 'Tiempo', 'Ingredientes', 'Estado', 'Fecha Registro'];
    }
}
