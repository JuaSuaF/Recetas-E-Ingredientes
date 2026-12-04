<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['recipe_id', 'ingredient_id', 'quantity', 'unit', 'status', 'registerby'])]
class IngredientRecipe extends Model
{
    use HasFactory;

    protected $table = 'ingredients_recipes';
    protected $primaryKey = 'id';

    /**
     * Relación con la receta.
     */
    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class, 'recipe_id');
    }

    /**
     * Relación con el ingrediente.
     */
    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class, 'ingredient_id');
    }
}
