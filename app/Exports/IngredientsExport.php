<?php

namespace App\Exports;

use App\Models\Ingredient;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class IngredientsExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return Ingredient::select('id', 'name', 'description', 'unit', 'status', 'created_at')->get();
    }

    public function headings(): array
    {
        return ['ID', 'Nombre', 'Descripción', 'Unidad', 'Estado', 'Fecha Registro'];
    }
}
