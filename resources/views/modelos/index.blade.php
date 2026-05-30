@extends('adminlte::page')

@section('title', 'Modelos de Vehículos')

@section('content_header')
    <h1>Modelos de Vehículos</h1>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <button type="button" class="btn btn-primary btn-sm float-right" id="btn-nuevo">
                <i class="fas fa-plus"></i> Nuevo Modelo
            </button>
            <h4>Listado de Modelos de Vehículos</h4>
        </div>
        <div class="card-body">
            <table class="table table-striped" id="datatable">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Código</th>
                        <th>Marca</th>
                        <th>Descripción</th>
                        <th>Creación</th>
                        <th>Actualización</th>
                        <th width="20">Editar</th>
                        <th width="20">Eliminar</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
        <div class="modal fade" id="FormModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="FormModalTitle">Formulario de Modelos</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        ...
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection

@section('js')
    <script>
        $(document).ready(function() {
            if ($.fn.DataTable.isDataTable('#datatable')) {
                $('#datatable').DataTable().clear().destroy();
            }

            $('#datatable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('modelos.index') }}",
                columns: [{
                        data: 'nombre'
                    },
                    {
                        data: 'codigo'
                    },
                    {
                        data: 'marca'
                    },
                    {
                        data: 'descripcion'
                    },
                    {
                        data: 'created_at'
                    },
                    {
                        data: 'updated_at'
                    },
                    {
                        data: 'edit',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'delete',
                        orderable: false,
                        searchable: false
                    },
                ],
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.10.16/i18n/Spanish.json',
                },
            });
        });

        $(document).on('submit', '.frmEliminar', function(e) {
            e.preventDefault();
            var form = $(this);
            Swal.fire({
                title: 'Está seguro de Eliminar?',
                text: 'Esta acción es irreversible!',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Si, eliminar!',
                cancelButtonText: 'No, cancelar!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: form.attr('action'),
                        type: form.attr('method'),
                        data: form.serialize(),
                        success: function(response) {
                            refreshTable();
                            Swal.fire('Proceso Existoso', response.message, 'success');
                        },
                        error: function(xhr) {
                            var response = xhr.responseJSON;
                            Swal.fire('Ocurrió un Error', response.message, 'error');
                        }
                    });
                }
            });
        });

        $('#btn-nuevo').click(function() {
            $.ajax({
                url: "{{ route('modelos.create') }}",
                type: 'GET',
                success: function(response) {
                    $('#FormModal #FormModalTitle').html('Nuevo Modelo');
                    $('#FormModal .modal-body').html(response);
                    $('#FormModal').modal('show');

                    $('#FormModal form').on('submit', function(e) {
                        e.preventDefault();
                        var form = $(this);
                        var formData = new FormData(this);

                        clearFormErrors(form);

                        $.ajax({
                            url: form.attr('action'),
                            type: form.attr('method'),
                            data: formData,
                            processData: false,
                            contentType: false,
                            headers: {
                                'Accept': 'application/json'
                            },
                            success: function(response) {
                                $('#FormModal').modal('hide');
                                refreshTable();
                                Swal.fire('Proceso Existoso', response.message,
                                    'success');
                            },
                            error: function(xhr) {
                                if (xhr.status === 422 && xhr.responseJSON && xhr
                                    .responseJSON.errors) {
                                    renderFormErrors(form, xhr.responseJSON.errors);
                                    return;
                                }

                                var response = xhr.responseJSON || {};
                                Swal.fire('Ocurrió un Error', response.message ||
                                    'No se pudo completar la operación', 'error'
                                );
                            }
                        });
                    });
                }
            });
        });

        $(document).on('click', '.btn-editar', function() {
            var id = $(this).attr('id');
            $.ajax({
                url: "{{ route('modelos.edit', 'id') }}".replace('id', id),
                type: 'GET',
                success: function(response) {
                    $('#FormModal #FormModalTitle').html('Modificar Modelo');
                    $('#FormModal .modal-body').html(response);
                    $('#FormModal').modal('show');

                    $('#FormModal form').on('submit', function(e) {
                        e.preventDefault();
                        var form = $(this);
                        var formData = new FormData(this);

                        clearFormErrors(form);

                        $.ajax({
                            url: form.attr('action'),
                            type: form.attr('method'),
                            data: formData,
                            processData: false,
                            contentType: false,
                            headers: {
                                'Accept': 'application/json'
                            },
                            success: function(response) {
                                $('#FormModal').modal('hide');
                                refreshTable();
                                Swal.fire('Proceso Existoso', response.message,
                                    'success');
                            },
                            error: function(xhr) {
                                if (xhr.status === 422 && xhr.responseJSON && xhr
                                    .responseJSON.errors) {
                                    renderFormErrors(form, xhr.responseJSON.errors);
                                    return;
                                }

                                var response = xhr.responseJSON || {};
                                Swal.fire('Ocurrió un Error', response.message ||
                                    'No se pudo completar la operación', 'error'
                                );
                            }
                        });
                    });
                }
            });
        });

        function refreshTable() {
            if ($.fn.DataTable.isDataTable('#datatable')) {
                $('#datatable').DataTable().ajax.reload(null, false);
            }
        }

        function clearFormErrors(form) {
            form.find('.is-invalid').removeClass('is-invalid');
            form.find('.invalid-feedback').text('');
        }

        function renderFormErrors(form, errors) {
            clearFormErrors(form);

            Object.keys(errors).forEach(function(field) {
                var input = form.find('[name="' + field + '"]');
                var errorBox = form.find('#error-' + field);

                input.addClass('is-invalid');
                errorBox.text(errors[field][0] || '');
            });
        }
    </script>

    @if (session('success') != null)
        <script>
            Swal.fire({
                title: 'Operación exitosa',
                text: "{{ session('success') }}",
                icon: 'success',
                draggable: true
            });
        </script>
    @endif

    @if (session('error') != null)
        <script>
            Swal.fire({
                title: 'Ocurrió un Error',
                text: "{{ session('error') }}",
                icon: 'error',
                draggable: true
            });
        </script>
    @endif
@endsection