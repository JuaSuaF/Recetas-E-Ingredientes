<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Http\Requests\IngredientRequest;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Exception;

class IngredientController extends Controller
{
    public function index()
    {
        $ingredients = Ingredient::all();

        return view('ingredients.index', compact('ingredients'));
    }

    public function create()
    {
        return view('ingredients.create');
    }

    public function store(IngredientRequest $request)
    {
        Ingredient::create($request->validated());

        return redirect()
            ->route('ingredients.index')
            ->with('successMsg', 'El ingrediente se registró exitosamente.');
    }

    public function show(string $id)
    {
        $ingredient = Ingredient::with('ingredients_recipes.recipe')->findOrFail($id);

        return view('ingredients.show', compact('ingredient'));
    }

    public function edit(string $id)
    {
        $ingredient = Ingredient::findOrFail($id);

        return view('ingredients.edit', compact('ingredient'));
    }

    public function update(IngredientRequest $request, string $id)
    {
        $ingredient = Ingredient::findOrFail($id);

        $ingredient->update($request->validated());

        return redirect()
            ->route('ingredients.index')
            ->with('successMsg', 'El ingrediente se actualizó exitosamente.');
    }

    public function destroy(Ingredient $ingredient)
    {
        try {
            $ingredient->delete();

            return redirect()
                ->route('ingredients.index')
                ->with('successMsg', 'El ingrediente se eliminó exitosamente.');
        } catch (QueryException $e) {
            Log::error('Error al eliminar el ingrediente: ' . $e->getMessage());
            return redirect()
                ->route('ingredients.index')
                ->withErrors('El registro que desea eliminar tiene información relacionada. Comuníquese con el Administrador');
        } catch (Exception $e) {
            Log::error('Error inesperado al eliminar el ingrediente: ' . $e->getMessage());
            return redirect()
                ->route('ingredients.index')
                ->withErrors('Ocurrió un error inesperado al eliminar el registro. Comuníquese con el Administrador');
        }
    }

    public function cambioestadoingredient(Request $request)
    {
        $ingredient = Ingredient::find($request->id);
        $ingredient->status = $request->estado;
        $ingredient->save();
    }
}
