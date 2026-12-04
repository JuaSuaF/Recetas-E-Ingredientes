<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\ReporteController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Página principal: pública
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Login, registro y cierre de sesión
Auth::routes();

// Rutas protegidas: requieren iniciar sesión
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Recetas
    Route::resource('recipes', RecipeController::class);

    // Ingredientes
    Route::resource('ingredients', IngredientController::class);

    // Cambio de estado
    Route::post('/cambioestadorecipe',    [RecipeController::class,    'cambioestadorecipe'])->name('cambioestadorecipe');
    Route::post('/cambioestadoingredient', [IngredientController::class, 'cambioestadoingredient'])->name('cambioestadoingredient');

    // Reportes PDF
    Route::get('/reportes/pdf-recetas',      [ReporteController::class, 'pdfRecetas'])->name('reportes.pdf.recetas');
    Route::get('/reportes/pdf-ingredientes', [ReporteController::class, 'pdfIngredients'])->name('reportes.pdf.ingredients');

    // Reportes Excel
    Route::get('/reportes/excel-recetas',      [ReporteController::class, 'excelRecetas'])->name('reportes.excel.recetas');
    Route::get('/reportes/excel-ingredientes', [ReporteController::class, 'excelIngredients'])->name('reportes.excel.ingredients');

    // Reportes PDF por ID (fila)
    Route::get('/reportes/pdf-receta/{id}',      [ReporteController::class, 'pdfReceta'])->name('reportes.pdf.receta.id');
    Route::get('/reportes/pdf-ingrediente/{id}', [ReporteController::class, 'pdfIngredient'])->name('reportes.pdf.ingredient.id');

    // Reportes Excel por ID (fila)
    Route::get('/reportes/excel-receta/{id}',      [ReporteController::class, 'excelReceta'])->name('reportes.excel.receta.id');
    Route::get('/reportes/excel-ingrediente/{id}', [ReporteController::class, 'excelIngredient'])->name('reportes.excel.ingredient.id');
});
