@extends('layouts.app')

@section('title', 'Ver Datos del Ingrediente')

@section('content')

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
        </div>
    </section>

    @include('layouts.partials.msg')

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">

                    <div class="card">

                        <div class="card-header bg-secondary"
                             style="font-size: 1.75rem; font-weight: 500; line-height: 1.2; margin-bottom: 0.5rem;">
                            @yield('title')
                        </div>

                        <div class="card-body">

                            <div class="panel panel-primary">
                                <div class="panel-body">

                                    {{-- Nombre --}}
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group label-floating">
                                                <label class="control-label">Ingrediente</label>
                                                <p>{{ $ingredient->name }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Descripción --}}
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group label-floating">
                                                <label class="control-label">Descripción</label>
                                                <p>{{ $ingredient->description ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Recetas asociadas --}}
                                    <div class="row">
                                        <div class="col-lg-12">

                                            <label class="control-label">
                                                Recetas que usan este ingrediente
                                            </label>

                                            <div class="table-responsive">
                                                <table class="table table-bordered table-hover">
                                                    <thead class="text-primary">
                                                        <tr>
                                                            <th>Receta</th>
                                                            <th>Cantidad</th>
                                                            <th>Unidad</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse($ingredient->ingredients_recipes as $pivot)
                                                            <tr>
                                                                <td>{{ $pivot->recipe->name ?? 'Receta no disponible' }}</td>
                                                                <td>{{ $pivot->quantity }}</td>
                                                                <td>{{ $pivot->unit }}</td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="3" class="text-center">
                                                                    Este ingrediente no está en ninguna receta.
                                                                </td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>

                        <div class="card-footer">
                            <div class="row">
                                <div class="col-lg-2 col-xs-4">
                                    <a href="{{ route('ingredients.index') }}"
                                       class="btn btn-danger btn-block btn-flat">
                                        Atrás
                                    </a>
                                </div>
                                <div class="col-lg-2 col-xs-4">
                                    <a href="{{ route('ingredients.edit', $ingredient->id) }}"
                                       class="btn btn-info btn-block btn-flat">
                                        Editar
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section>

</div>

@endsection
