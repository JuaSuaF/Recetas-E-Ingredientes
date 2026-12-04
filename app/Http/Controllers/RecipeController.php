<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Ingredient;
use App\Http\Requests\RecipeRequest;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Exception;

class RecipeController extends Controller
{
    public function index()
    {
        $recipes = Recipe::with('ingredients')->get();

        return view('recipes.index', compact('recipes'));
    }

    public function create()
    {
        $ingredients = Ingredient::all();

        return view('recipes.create', compact('ingredients'));
    }

    public function store(RecipeRequest $request)
    {
        $recipe = Recipe::create($request->validated());

        $this->syncIngredients($recipe, $request);

        return redirect()
            ->route('recipes.index')
            ->with('successMsg', 'La receta se guardó exitosamente.');
    }

    public function show(string $id)
    {
        $recipe = Recipe::with('ingredients')->findOrFail($id);

        return view('recipes.show', compact('recipe'));
    }

    public function edit(string $id)
    {
        $recipe = Recipe::with('ingredients')->findOrFail($id);
        $ingredients = Ingredient::all();

        return view('recipes.edit', compact('recipe', 'ingredients'));
    }

    public function update(RecipeRequest $request, string $id)
    {
        $recipe = Recipe::findOrFail($id);

        $recipe->update($request->validated());

        $this->syncIngredients($recipe, $request);

        return redirect()
            ->route('recipes.index')
            ->with('successMsg', 'La receta se actualizó exitosamente.');
    }

    public function destroy(Recipe $recipe)
    {
        try {
            $recipe->delete();

            return redirect()
                ->route('recipes.index')
                ->with('successMsg', 'La receta se eliminó exitosamente.');
        } catch (QueryException $e) {
            Log::error('Error al eliminar la receta: ' . $e->getMessage());
            return redirect()
                ->route('recipes.index')
                ->withErrors('El registro que desea eliminar tiene información relacionada. Comuníquese con el Administrador');
        } catch (Exception $e) {
            Log::error('Error inesperado al eliminar la receta: ' . $e->getMessage());
            return redirect()
                ->route('recipes.index')
                ->withErrors('Ocurrió un error inesperado al eliminar el registro. Comuníquese con el Administrador');
        }
    }

    public function cambioestadorecipe(Request $request)
    {
        $recipe = Recipe::find($request->id);
        $recipe->status = $request->estado;
        $recipe->save();
    }

    /**
     * Sincroniza los ingredientes asociados a la receta con sus datos pivote.
     */
    private function syncIngredients(Recipe $recipe, RecipeRequest $request): void
    {
        $ingredientsData = [];

        if ($request->has('ingredients')) {
            foreach ($request->ingredients as $ingredientId => $data) {
                if (!empty($data['selected'])) {
                    $ingredientsData[$ingredientId] = [
                        'quantity' => $data['quantity'] ?? null,
                        'unit'     => $data['unit'] ?? null,
                    ];
                }
            }
        }

        $recipe->ingredients()->sync($ingredientsData);
    }
}
