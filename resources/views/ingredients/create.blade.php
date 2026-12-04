@extends('layouts.app')

@section('title', 'Crear Ingrediente')

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Crear Ingrediente</h1>
        </div>
    </section>

    @include('layouts.partials.msg')

    <section class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-12">

                    <div class="card card-secondary">

                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-leaf mr-2"></i>
                                Información del ingrediente
                            </h3>
                        </div>

                        <form method="POST" action="{{ route('ingredients.store') }}">
                            @csrf

                            <div class="card-body">
                                <div class="row">

                                    {{-- Nombre --}}
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>
                                                Nombre del ingrediente
                                                <strong class="text-danger">(*)</strong>
                                            </label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                name="name"
                                                placeholder="Ej. Harina de trigo"
                                                value="{{ old('name') }}"
                                                autocomplete="off"
                                                required>
                                        </div>
                                    </div>

                                    {{-- Unidad --}}
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>
                                                Unidad de medida
                                                <strong class="text-danger">(*)</strong>
                                            </label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                name="unit"
                                                placeholder="Ej. gramos, litros, tazas"
                                                value="{{ old('unit') }}"
                                                required>
                                        </div>
                                    </div>

                                    {{-- Descripción --}}
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Descripción</label>
                                            <textarea
                                                class="form-control"
                                                name="description"
                                                rows="3"
                                                placeholder="Descripción opcional del ingrediente">{{ old('description') }}</textarea>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i>
                                    Registrar ingrediente
                                </button>
                                <a href="{{ route('ingredients.index') }}" class="btn btn-secondary ml-2">
                                    <i class="fas fa-arrow-left mr-1"></i>
                                    Volver
                                </a>
                            </div>

                        </form>

                    </div>

                </div>
            </div>

        </div>
    </section>

</div>
@endsection
