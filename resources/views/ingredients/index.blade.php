@extends('layouts.app')

@section('title', 'Listado de Ingredientes')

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
                                <a href="{{ route('reportes.pdf.ingredients') }}"
                                   class="btn btn-danger btn-sm mr-1"
                                   target="_blank"
                                   title="Generar Reporte PDF">
                                    <i class="fas fa-file-pdf"></i> Generar Reporte
                                </a>
                                <a href="{{ route('ingredients.create') }}"
                                   class="btn btn-primary btn-sm"
                                   title="Nuevo ingrediente">
                                    <i class="fas fa-plus nav-icon"></i>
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
                                        <th>Ingrediente</th>
                                        <th>Descripción</th>
                                        <th>Estado</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($ingredients as $ingredient)
                                        <tr>
                                            <td>{{ $ingredient->id }}</td>
                                            <td>{{ $ingredient->name }}</td>
                                            <td>{{ $ingredient->description }}</td>

                                            <td>
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-estado"
                                                    data-id="{{ $ingredient->id }}"
                                                    data-estado="{{ $ingredient->status ? 1 : 0 }}"
                                                    data-url="{{ route('cambioestadoingredient') }}"
                                                    style="min-width:90px; background-color:{{ $ingredient->status ? '#28a745' : '#dc3545' }}; color:#fff; border:none;">
                                                    {{ $ingredient->status ? 'Activo' : 'Inactivo' }}
                                                </button>
                                            </td>

                                            <td>
                                                {{-- Ver --}}
                                                <a href="{{ route('ingredients.show', $ingredient->id) }}"
                                                   class="btn btn-warning btn-sm"
                                                   title="Ver">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                {{-- Editar --}}
                                                <a href="{{ route('ingredients.edit', $ingredient->id) }}"
                                                   class="btn btn-info btn-sm"
                                                   title="Editar">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>

                                                {{-- Eliminar --}}
                                                <form class="d-inline delete-form" action="{{ route('ingredients.destroy', $ingredient) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-sm btn-confirmar-eliminar" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">
                                                No hay ingredientes registrados.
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
        text: 'Esta acción eliminará el ingrediente y no se puede deshacer.',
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
