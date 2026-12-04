<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'description', 'unit', 'status'])]
class Ingredient extends Model
{
    use HasFactory;

    protected $table = 'ingredients';
    protected $primaryKey = 'id';

    /**
     * Relación uno a muchos con la tabla intermedia/detalle.
     */
    public function ingredients_recipes(): HasMany
    {
        return $this->hasMany(IngredientRecipe::class, 'ingredient_id');
    }

    /**
     * Relación muchos a muchos con Recetas a través de la tabla pivote.
     */
    public function recipes(): BelongsToMany
    {
        return $this->belongsToMany(Recipe::class, 'ingredients_recipes', 'ingredient_id', 'recipe_id')
                    ->withPivot('quantity', 'unit')
                    ->withTimestamps();
    }
}
