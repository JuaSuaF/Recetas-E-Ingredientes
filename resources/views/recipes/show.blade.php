@extends('layouts.app')

@section('title', 'Detalle de Receta')

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>{{ $recipe->name }}</h1>
        </div>
    </section>

    @include('layouts.partials.msg')

    <section class="content">
        <div class="container-fluid">
            <div class="row">

                {{-- Información de la receta --}}
                <div class="col-md-6">
                    <div class="card card-secondary">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-utensils mr-2"></i>
                                Información de la receta
                            </h3>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th style="width:35%">ID</th>
                                    <td>{{ $recipe->id }}</td>
                                </tr>
                                <tr>
                                    <th>Nombre</th>
                                    <td>{{ $recipe->name }}</td>
                                </tr>
                                <tr>
                                    <th>Descripción</th>
                                    <td>{{ $recipe->description }}</td>
                                </tr>
                                <tr>
                                    <th>Instrucciones</th>
                                    <td>{{ $recipe->instructions }}</td>
                                </tr>
                                <tr>
                                    <th>Tiempo de preparación</th>
                                    <td>{{ $recipe->prep_time_minutes }} min</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Ingredientes asociados --}}
                <div class="col-md-6">
                    <div class="card card-secondary">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-leaf mr-2"></i>
                                Ingredientes de la receta
                            </h3>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered table-hover">
                                <thead class="text-primary">
                                    <tr>
                                        <th>Ingrediente</th>
                                        <th>Cantidad</th>
                                        <th>Unidad</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recipe->ingredients as $ingredient)
                                        <tr>
                                            <td>{{ $ingredient->name }}</td>
                                            <td>{{ $ingredient->pivot->quantity }}</td>
                                            <td>{{ $ingredient->pivot->unit }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center">
                                                No hay ingredientes asociados a esta receta.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row">
                <div class="col-md-12">
                    <a href="{{ route('recipes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Volver
                    </a>
                    <a href="{{ route('recipes.edit', $recipe->id) }}" class="btn btn-primary ml-2">
                        <i class="fas fa-pencil-alt mr-1"></i>
                        Editar
                    </a>
                </div>
            </div>

        </div>
    </section>

</div>
@endsection
