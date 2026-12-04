<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Ingredient;
use App\Exports\RecipesExport;
use App\Exports\IngredientsExport;
use App\Exports\RecipeExport;
use App\Exports\IngredientExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    // ── PDF Recetas ────────────────────────────────────────────────
    public function pdfRecetas()
    {
        $recipes = Recipe::with('ingredients')->get();

        $data = [
            'titulo' => 'Reporte General de Recetas',
            'fecha'  => now()->format('d/m/Y H:i'),
            'recipes' => $recipes,
        ];

        $pdf = Pdf::loadView('reportes.pdf_recetas', $data)
                  ->setPaper('a4', 'portrait');

        return $pdf->stream('recetas.pdf');
    }

    // ── PDF Ingredientes ───────────────────────────────────────────
    public function pdfIngredients()
    {
        $ingredients = Ingredient::all();

        $data = [
            'titulo'      => 'Reporte General de Ingredientes',
            'fecha'       => now()->format('d/m/Y H:i'),
            'ingredients' => $ingredients,
        ];

        $pdf = Pdf::loadView('reportes.pdf_ingredients', $data)
                  ->setPaper('a4', 'portrait');

        return $pdf->stream('ingredientes.pdf');
    }

    // ── Excel Recetas ──────────────────────────────────────────────
    public function excelRecetas()
    {
        return Excel::download(new RecipesExport, 'recetas.xlsx');
    }

    // ── Excel Ingredientes ─────────────────────────────────────────
    public function excelIngredients()
    {
        return Excel::download(new IngredientsExport, 'ingredientes.xlsx');
    }

    // ── PDF por ID: Receta ─────────────────────────────────────────
    public function pdfReceta($id)
    {
        $recipe = Recipe::with('ingredients')->findOrFail($id);

        $data = [
            'recipe' => $recipe,
            'fecha'  => now()->format('d/m/Y H:i'),
        ];

        $pdf = Pdf::loadView('reportes.pdf_receta_id', $data)
                  ->setPaper('a4', 'portrait');

        return $pdf->stream('receta-' . $recipe->id . '.pdf');
    }

    // ── PDF por ID: Ingrediente ────────────────────────────────────
    public function pdfIngredient($id)
    {
        $ingredient = Ingredient::findOrFail($id);

        $data = [
            'ingredient' => $ingredient,
            'fecha'      => now()->format('d/m/Y H:i'),
        ];

        $pdf = Pdf::loadView('reportes.pdf_ingredient_id', $data)
                  ->setPaper('a4', 'portrait');

        return $pdf->stream('ingrediente-' . $ingredient->id . '.pdf');
    }

    // ── Excel por ID: Receta ───────────────────────────────────────
    public function excelReceta($id)
    {
        $recipe = Recipe::with('ingredients')->findOrFail($id);
        return Excel::download(new RecipeExport($recipe), 'receta-' . $id . '.xlsx');
    }

    // ── Excel por ID: Ingrediente ──────────────────────────────────
    public function excelIngredient($id)
    {
        $ingredient = Ingredient::findOrFail($id);
        return Excel::download(new IngredientExport($ingredient), 'ingrediente-' . $id . '.xlsx');
    }
}
