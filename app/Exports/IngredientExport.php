<?php

namespace App\Exports;

use App\Models\Ingredient;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class IngredientExport implements FromArray, WithHeadings
{
    protected $ingredient;

    public function __construct(Ingredient $ingredient)
    {
        $this->ingredient = $ingredient;
    }

    public function array(): array
    {
        return [[
            $this->ingredient->id,
            $this->ingredient->name,
            $this->ingredient->description,
            $this->ingredient->unit,
            $this->ingredient->status ? 'Activo' : 'Inactivo',
            $this->ingredient->created_at->format('d/m/Y'),
        ]];
    }

    public function headings(): array
    {
        return ['ID', 'Nombre', 'Descripción', 'Unidad', 'Estado', 'Fecha Registro'];
    }
}
