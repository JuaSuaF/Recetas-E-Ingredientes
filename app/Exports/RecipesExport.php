<?php

namespace App\Exports;

use App\Models\Recipe;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RecipesExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return Recipe::select('id', 'name', 'description', 'instructions', 'prep_time_minutes', 'status', 'created_at')->get();
    }

    public function headings(): array
    {
        return ['ID', 'Nombre', 'Descripción', 'Instrucciones', 'Tiempo (min)', 'Estado', 'Fecha Registro'];
    }
}
