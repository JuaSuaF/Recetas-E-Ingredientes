@extends('layouts.app')

@section('title', 'Listado de Recetas')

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

                            <div class="float-right">
                                <a href="{{ route('recipes.create') }}"
                                   class="btn btn-primary btn-sm"
                                   title="Nueva receta">
                                    <i class="fas fa-plus"></i>
                                </a>
                            </div>

                        </div>

                        <div class="card-body">

                            <table id="example1"
                                   class="table table-bordered table-hover"
                                   style="width:100%">

                                <thead class="text-primary">
                                    <tr>
                                        <th>ID</th>
                                        <th>Receta</th>
                                        <th>Descripción</th>
                                        <th>Tiempo (min)</th>
                                        <th>Ingredientes</th>
                                        <th>Estado</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($recipes as $recipe)

                                        <tr>
                                            <td>{{ $recipe->id }}</td>
                                            <td>{{ $recipe->name }}</td>
                                            <td>{{ $recipe->description }}</td>
                                            <td>{{ $recipe->prep_time_minutes }} min</td>

                                            <td>
                                                @if($recipe->ingredients->count() > 0)
                                                    <span class="badge badge-info">
                                                        {{ $recipe->ingredients->count() }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">Sin ingredientes</span>
                                                @endif
                                            </td>

                                            <td>
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-estado"
                                                    data-id="{{ $recipe->id }}"
                                                    data-estado="{{ $recipe->status ? 1 : 0 }}"
                                                    data-url="{{ route('cambioestadorecipe') }}"
                                                    style="min-width:90px; background-color:{{ $recipe->status ? '#28a745' : '#dc3545' }}; color:#fff; border:none;">
                                                    {{ $recipe->status ? 'Activo' : 'Inactivo' }}
                                                </button>
                                            </td>

                                            <td>
                                                {{-- Excel individual --}}
                                                <a href="{{ route('reportes.excel.receta.id', $recipe->id) }}"
                                                   class="btn btn-success btn-sm"
                                                   title="Exportar Excel">
                                                    <i class="fas fa-file-excel"></i>
                                                </a>

                                                {{-- Ver --}}
                                                <a href="{{ route('recipes.show', $recipe->id) }}"
                                                   class="btn btn-warning btn-sm"
                                                   title="Ver">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                {{-- Editar --}}
                                                <a href="{{ route('recipes.edit', $recipe->id) }}"
                                                   class="btn btn-info btn-sm"
                                                   title="Editar">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>

                                                {{-- Eliminar --}}
                                                <form class="d-inline delete-form" action="{{ route('recipes.destroy', $recipe) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-sm btn-confirmar-eliminar" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                                </form>
                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="7" class="text-center">
                                                No hay recetas registradas.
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
    </section>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).on('click', '.btn-confirmar-eliminar', function () {
    var form = $(this).closest('form');
    Swal.fire({
        title: '¿Estás seguro?',
        text: 'Esta acción eliminará la receta y no se puede deshacer.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then(function (result) {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});

$(document).on('click', '.btn-estado', function () {
    var btn    = $(this);
    var id     = btn.data('id');
    var estado = btn.data('estado') == 1 ? 0 : 1;
    var url    = btn.data('url');

    $.ajax({
        url: url,
        method: 'POST',
        data: { _token: '{{ csrf_token() }}', id: id, estado: estado },
        success: function () {
            btn.data('estado', estado);
            if (estado == 1) {
                btn.text('Activo').css('background-color', '#28a745');
            } else {
                btn.text('Inactivo').css('background-color', '#dc3545');
            }
        }
    });
});
</script>
@endpush
