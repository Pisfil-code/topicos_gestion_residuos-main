@extends('adminlte::page')

@section('title', 'Tipos de Vehículo')

@section('content_header')
    <h1>Tipos de Vehículo</h1>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <button type="button" class="btn btn-primary btn-sm float-right" id="btn-nuevo">
                <i class="fas fa-plus"></i> Nuevo Tipo de Vehículo
            </button>
            <h4>Listado de Tipos de Vehículo</h4>
        </div>
        <div class="card-body">
            <table class="table table-striped" id="datatable">
                <thead>
                    <tr>
                        <th>Tipo de Vehículo</th>
                        <th>Abreviatura</th>
                        <th>Descripción</th>
                        <th width="100">Acciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <!-- Modal para Crear -->
    <div class="modal fade" id="modal-create" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Cargando...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Editar -->
    <div class="modal fade" id="modal-edit" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Cargando...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            // Inicializar DataTable
            if ($.fn.DataTable.isDataTable('#datatable')) {
                $('#datatable').DataTable().clear().destroy();
            }

            var table = $('#datatable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('tipovehiculo.index') }}",
                columns: [
                    { data: 'tipo_vehiculo' },
                    { data: 'abreviatura' },
                    { data: 'descripcion' },
                    { data: 'acciones', orderable: false, searchable: false }
                ],
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.10.16/i18n/Spanish.json',
                },
            });

            // Abrir modal para crear
            $('#btn-nuevo').click(function() {
                $.ajax({
                    url: "{{ route('tipovehiculo.create') }}",
                    type: 'GET',
                    success: function(response) {
                        $('#modal-create .modal-content').html(response);
                        $('#modal-create').modal('show');
                    },
                    error: function(xhr) {
                        console.log(xhr);
                        Swal.fire('Error', 'No se pudo cargar el formulario', 'error');
                    }
                });
            });

            // Guardar nuevo registro
            $(document).on('click', '#btn-guardar-crear', function() {
                var formData = new FormData($('#form-create-tipovehiculo')[0]);
                
                $.ajax({
                    url: "{{ route('tipovehiculo.store') }}",
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        $('#modal-create').modal('hide');
                        table.ajax.reload();
                        Swal.fire('Éxito', response.success, 'success');
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            var errors = xhr.responseJSON.errors;
                            $('.is-invalid').removeClass('is-invalid');
                            
                            if (errors.tipo_vehiculo) {
                                $('#tipo_vehiculo').addClass('is-invalid');
                                $('#error-tipo_vehiculo').text(errors.tipo_vehiculo[0]);
                            }
                            if (errors.abreviatura) {
                                $('#abreviatura').addClass('is-invalid');
                                $('#error-abreviatura').text(errors.abreviatura[0]);
                            }
                            if (errors.descripcion) {
                                $('#descripcion').addClass('is-invalid');
                                $('#error-descripcion').text(errors.descripcion[0]);
                            }
                        } else {
                            Swal.fire('Error', 'Ocurrió un error al guardar', 'error');
                        }
                    }
                });
            });

            // Abrir modal para editar - CORREGIDO
            $(document).on('click', '.btn-editar', function() {
                var id = $(this).data('id');
                // CORRECCIÓN: Usar la URL correctamente sin doble slash
                var editUrl = '/tipovehiculo/' + id + '/edit';
                var showUrl = '/tipovehiculo/' + id;
                
                // Primero cargar el formulario de edición
                $.ajax({
                    url: editUrl,
                    type: 'GET',
                    success: function(response) {
                        $('#modal-edit .modal-content').html(response);
                        $('#modal-edit').modal('show');
                        
                        // Luego cargar los datos del registro
                        $.ajax({
                            url: showUrl,
                            type: 'GET',
                            success: function(data) {
                                $('#edit_id').val(data.id);
                                $('#edit_tipo_vehiculo').val(data.tipo_vehiculo);
                                $('#edit_abreviatura').val(data.abreviatura);
                                $('#edit_descripcion').val(data.descripcion);
                            },
                            error: function(xhr) {
                                console.error('Error al cargar datos:', xhr);
                                Swal.fire('Error', 'No se pudieron cargar los datos del registro', 'error');
                            }
                        });
                    },
                    error: function(xhr) {
                        console.log(xhr);
                        $('#modal-edit .modal-content').html(`
                            <div class="modal-header">
                                <h5 class="modal-title text-danger">Error</h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <p>Error ${xhr.status}: No se pudo cargar el formulario</p>
                                <p>URL: ${editUrl}</p>
                                <p>Respuesta: ${xhr.responseText}</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                            </div>
                        `);
                        $('#modal-edit').modal('show');
                    }
                });
            });

            // Actualizar registro
            $(document).on('click', '#btn-guardar-editar', function() {
                var id = $('#edit_id').val();
                var formData = new FormData($('#form-edit-tipovehiculo')[0]);
                var updateUrl = '/tipovehiculo/' + id;
                
                $.ajax({
                    url: updateUrl,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        $('#modal-edit').modal('hide');
                        table.ajax.reload();
                        Swal.fire('Éxito', response.success, 'success');
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            var errors = xhr.responseJSON.errors;
                            $('.is-invalid').removeClass('is-invalid');
                            
                            if (errors.tipo_vehiculo) {
                                $('#edit_tipo_vehiculo').addClass('is-invalid');
                                $('#error-edit-tipo_vehiculo').text(errors.tipo_vehiculo[0]);
                            }
                            if (errors.abreviatura) {
                                $('#edit_abreviatura').addClass('is-invalid');
                                $('#error-edit-abreviatura').text(errors.abreviatura[0]);
                            }
                            if (errors.descripcion) {
                                $('#edit_descripcion').addClass('is-invalid');
                                $('#error-edit-descripcion').text(errors.descripcion[0]);
                            }
                        } else {
                            Swal.fire('Error', 'Ocurrió un error al actualizar', 'error');
                        }
                    }
                });
            });

            // Eliminar registro
            $(document).on('click', '.btn-eliminar', function() {
                var id = $(this).data('id');
                Swal.fire({
                    title: '¿Está seguro de Eliminar?',
                    text: '¡Esta acción es irreversible!',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, eliminar!',
                    cancelButtonText: 'No, cancelar!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/tipovehiculo/' + id,
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                table.ajax.reload();
                                Swal.fire('Éxito', response.success, 'success');
                            },
                            error: function(xhr) {
                                Swal.fire('Error', 'Error al eliminar', 'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection