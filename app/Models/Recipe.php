<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'description', 'instructions', 'prep_time_minutes', 'status'])]
class Recipe extends Model
{
    use HasFactory;

    protected $table = 'recipes';
    protected $primaryKey = 'id';

    /**
     * Relación uno a muchos con la tabla intermedia/detalle.
     */
    public function ingredients_recipes(): HasMany
    {
        return $this->hasMany(IngredientRecipe::class, 'recipe_id');
    }

    /**
     * Relación muchos a muchos con Ingredientes a través de la tabla pivote.
     */
    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class, 'ingredients_recipes', 'recipe_id', 'ingredient_id')
                    ->withPivot('quantity', 'unit')
                    ->withTimestamps();
    }
}
