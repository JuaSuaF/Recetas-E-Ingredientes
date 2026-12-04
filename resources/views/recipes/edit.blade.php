@extends('layouts.app')

@section('title', 'Editar Receta')

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Editar Receta</h1>
        </div>
    </section>

    @include('layouts.partials.msg')

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">

                    <div class="card">

                        <div class="card-header bg-secondary">
                            <h3 class="card-title">Formulario de Receta</h3>
                        </div>

                        <form method="POST" action="{{ route('recipes.update', $recipe->id) }}">
                            @csrf
                            @method('PUT')

                            {{-- Datos de la receta --}}
                            <div class="card-body">
                                <div class="row">

                                    {{-- Nombre --}}
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>
                                                Nombre
                                                <strong style="color:red;">(*)</strong>
                                            </label>
                                            <input type="text" class="form-control" name="name"
                                                value="{{ old('name', $recipe->name) }}" required>
                                        </div>
                                    </div>

                                    {{-- Tiempo de preparación --}}
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>
                                                Tiempo de preparación (minutos)
                                                <strong style="color:red;">(*)</strong>
                                            </label>
                                            <input type="number" class="form-control" name="prep_time_minutes"
                                                min="1"
                                                value="{{ old('prep_time_minutes', $recipe->prep_time_minutes) }}" required>
                                        </div>
                                    </div>

                                    {{-- Porciones --}}
                                    {{-- Descripción --}}
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Descripción</label>
                                            <textarea class="form-control" name="description" rows="3">{{ old('description', $recipe->description) }}</textarea>
                                        </div>
                                    </div>

                                    {{-- Instrucciones --}}
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>
                                                Instrucciones
                                                <strong style="color:red;">(*)</strong>
                                            </label>
                                            <textarea class="form-control" name="instructions" rows="5" required>{{ old('instructions', $recipe->instructions) }}</textarea>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            {{-- Ingredientes asociados --}}
                            <div class="card-body border-top">
                                <h5 class="mb-3">
                                    <i class="fas fa-leaf mr-1"></i>
                                    Ingredientes
                                </h5>

                                <div class="row mb-2 font-weight-bold text-muted">
                                    <div class="col-md-4">Ingrediente</div>
                                    <div class="col-md-4">Cantidad</div>
                                    <div class="col-md-4">Unidad</div>
                                </div>

                                @foreach($ingredients as $ingredient)
                                    @php
                                        $existing    = $recipe->ingredients->firstWhere('id', $ingredient->id);
                                        $isChecked   = old("ingredients.{$ingredient->id}.selected")
                                                        ?? ($existing ? '1' : null);
                                        $pivotQty    = old("ingredients.{$ingredient->id}.quantity")
                                                        ?? ($existing ? $existing->pivot->quantity : null);
                                        $pivotUnit   = old("ingredients.{$ingredient->id}.unit")
                                                        ?? ($existing ? $existing->pivot->unit : null);
                                    @endphp
                                    <div class="row align-items-center mb-2">
                                        <div class="col-md-4 d-flex align-items-center">
                                            <input type="checkbox"
                                                name="ingredients[{{ $ingredient->id }}][selected]"
                                                value="1" class="mr-2"
                                                {{ $isChecked ? 'checked' : '' }}>
                                            <label class="mb-0">{{ $ingredient->name }}</label>
                                        </div>
                                        <div class="col-md-4">
                                            <input type="number" class="form-control form-control-sm"
                                                name="ingredients[{{ $ingredient->id }}][quantity]"
                                                step="0.01" min="0"
                                                placeholder="Cantidad"
                                                value="{{ $pivotQty }}">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control form-control-sm"
                                                name="ingredients[{{ $ingredient->id }}][unit]"
                                                placeholder="Ej. gramos, tazas"
                                                value="{{ $pivotUnit }}">
                                        </div>
                                    </div>
                                @endforeach

                                @if($ingredients->isEmpty())
                                    <p class="text-muted">No hay ingredientes registrados.</p>
                                @endif
                            </div>

                            {{-- Botones --}}
                            <div class="card-footer">
                                <div class="row">
                                    <div class="col-md-2 col-6">
                                        <button type="submit" class="btn btn-primary btn-block">
                                            Guardar cambios
                                        </button>
                                    </div>
                                    <div class="col-md-2 col-6">
                                        <a href="{{ route('recipes.index') }}" class="btn btn-danger btn-block">
                                            Volver
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </form>

                    </div>

                </div>
            </div>
        </div>
    </section>

</div>
@endsection
