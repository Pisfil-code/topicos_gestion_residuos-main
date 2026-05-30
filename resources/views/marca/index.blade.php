@extends('adminlte::page')

@section('title', 'Marcas')

@section('content_header')
    <h1>Gestión de Marcas</h1>
@stop

@section('content')

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-end">
        <button id="create-marca-btn" class="btn btn-primary rounded mx-1 px-4">
            <i class="fas fa-plus me-2"></i> Nueva Marca
        </button>
    </div>

    <div class="card-body px-4 pb-4">

        <div class="table-responsive">

            <table id="marcas-table" class="table align-middle">

                <thead class="border-0">
                    <tr class="text-secondary small text-uppercase">
                        <th class="border-0">Logo</th>
                        <th class="border-0">Marca</th>
                        <th class="border-0">Descripción</th>
                        <th class="border-0">Creado el</th>
                        <th class="border-0">Actualizado el</th>
                        <th class="border-0 text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($marcas as $item)

                        <tr id="marca-{{ $item->id }}" class="border-top">

                            <td class="py-3">

                                @if($item->logo)

                                    <img 
                                        src="{{ asset('storage/' . $item->logo) }}"
                                        alt="Logo"
                                        width="50"
                                        height="50"
                                        class="rounded-3 object-fit-cover "
                                    >

                                @else

                                    <div class="bg-light text-secondary p-2 rounded-3 d-flex align-items-center justify-content-center text-center"
                                         style="width:50px; height:50px;">
                                         Sin Logo
                                    </div>

                                @endif

                            </td>

                            <td class="fw-semibold">
                                {{ $item->marca }}
                            </td>

                            <td class="text-secondary">
                                {{ $item->descripcion }}
                            </td>

                            <td class="text-secondary small">
                                {{ $item->created_at ? $item->created_at->format('d/m/Y H:i') : '' }}
                            </td>

                            <td class="text-secondary small">
                                {{ $item->updated_at ? $item->updated_at->format('d/m/Y H:i') : '' }}
                            </td>

                            <td>

                                <div class="d-flex justify-content-center">

                                    <button 
                                        data-id="{{ $item->id }}"
                                        class="btn btn-sm btn-light border rounded mx-1 edit-marca-btn"
                                        title="Editar"
                                    >
                                        <i class="fas fa-edit text-warning"></i>
                                    </button>

                                    <button 
                                        data-id="{{ $item->id }}"
                                        class="btn btn-sm btn-light border rounded mx-1 delete-marca-btn"
                                        title="Eliminar"
                                    >
                                        <i class="fas fa-trash text-danger"></i>
                                    </button>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>


    <!-- Modal -->
  <div class="modal fade" id="marca-modal" tabindex="-1" role="dialog" aria-labelledby="modal-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow rounded-4">

                <form id="marca-form" enctype="multipart/form-data">

                    <div class="modal-header border-0 px-4 pt-4 pb-2">
                        <div>
                            <h5 class="modal-title fw-bold mb-1" id="modal-title"></h5>
                        </div>

                        <button type="button" class="close border-0 bg-transparent" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class="fs-4">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body px-4 py-3">
                        <input type="hidden" id="marca-id">

                        <div class="form-group mb-3">
                            <label for="marca" class="form-label fw-semibold">Marca</label>
                            <input 
                                type="text" 
                                class="form-control rounded-3" 
                                id="marca" 
                                name="marca"
                                placeholder="Ej: Toyota, Tesla, Ford"
                            >
                            <div id="marca-error" class="invalid-feedback"></div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="descripcion" class="form-label fw-semibold">Descripción</label>
                            <textarea 
                                class="form-control rounded-3" 
                                id="descripcion" 
                                name="descripcion"
                                rows="3"
                                placeholder="Escribe una breve descripción de la marca"
                            ></textarea>
                            <div id="descripcion-error" class="invalid-feedback"></div>
                        </div>

                        <div class="bg-light rounded-4 p-3 mt-3">
                            <label class="form-label fw-semibold text-secondary mb-3">
                                <i class="fas fa-image mr-1"></i> Logo de la marca
                            </label>

                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="custom-file">
                                        <input 
                                            type="file" 
                                            class="custom-file-input" 
                                            id="logo" 
                                            name="logo" 
                                            accept="image/*"
                                        >
                                        <label class="custom-file-label text-truncate rounded-3" for="logo" data-browse="Elegir">
                                            Seleccionar imagen...
                                        </label>
                                    </div>

                                    <small class="text-muted d-block mt-2">
                                        Formatos permitidos: JPG, PNG, WEBP. Máx. 2MB.
                                    </small>

                                    <div id="logo-error" class="invalid-feedback d-block"></div>
                                </div>

                                <div class="col-md-4 text-center mt-3 mt-md-0">
                                    <div class="bg-white rounded-4 shadow-sm d-flex align-items-center justify-content-center mx-auto"
                                        style="height: 90px; width: 90px;">
                                        <img 
                                            id="logo-preview" 
                                            src="" 
                                            alt="Previsualización" 
                                            style="height: 80px; width: 80px; object-fit: cover; display: none; border-radius: 12px;"
                                        >
                                        <i id="logo-placeholder" class="fas fa-image text-muted"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 px-4 pb-4 pt-2">
                        <button type="button" class="btn btn-light rounded mx-1 px-4" data-dismiss="modal">
                            Cancelar
                        </button>

                        <button type="submit" id="save-marca-btn" class="btn btn-primary rounded mx-1 px-4">
                            <i class="fas fa-save mr-1"></i> Guardar
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Inicializar DataTables con traducción al español
    let table = $('#marcas-table').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.19/i18n/Spanish.json"
        },
        "responsive": true,
        "autoWidth": false,
        "order": [[ 1, "asc" ]], // Ordenar por la columna 1 (Marca) por defecto en lugar de la 0 (Logo)
        "columnDefs": [
            { "orderable": false, "targets": [0, 5] }, // Deshabilitar orden en logo y acciones
            { "searchable": false, "targets": [0, 4, 5] } // Deshabilitar filtro de búsqueda en logo, actualizado y acciones
        ]
    });

    // CSRF Token Setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Image Preview Logic
    $('#logo').on('change', function() {
        let file = this.files[0];
        if (file) {
            $(this).next('.custom-file-label').html(file.name);
            let reader = new FileReader();
            reader.onload = function(e) {
                $('#logo-preview').attr('src', e.target.result).show();
                $('#logo-placeholder').hide();
            }
            reader.readAsDataURL(file);
        } else {
            $(this).next('.custom-file-label').html('Seleccionar Imagen');
            $('#logo-preview').attr('src', '').hide();
            $('#logo-placeholder').show();
        }
    });

    // Open "Create" Modal
    $('#create-marca-btn').on('click', function() {
        $('#marca-form').trigger('reset');
        $('#marca-id').val('');
        $('#modal-title').text('Crear Nueva Marca');
        $('.form-control, .custom-file-input').removeClass('is-invalid');
        $('#logo-preview').attr('src', '').hide();
        $('#logo-placeholder').show();
        $('.custom-file-label').html('Seleccionar Imagen');
        $('#marca-modal').modal('show');
    });

    // Open "Edit" Modal
    $('#marcas-table').on('click', '.edit-marca-btn', function() {
        let id = $(this).data('id');
        $.get('/marca/' + id, function(data) {
            $('#marca-form').trigger('reset');
            $('.form-control, .custom-file-input').removeClass('is-invalid');
            $('#modal-title').text('Editar Marca');
            $('#marca-id').val(data.id);
            $('#marca').val(data.marca);
            $('#descripcion').val(data.descripcion);
            
            if (data.logo) {
                $('#logo-preview').attr('src', '/storage/' + data.logo).show();
                $('#logo-placeholder').hide();
                $('.custom-file-label').html('Cambiar Imagen');
            } else {
                $('#logo-preview').attr('src', '').hide();
                $('#logo-placeholder').show();
                $('.custom-file-label').html('Seleccionar Imagen');
            }
            
            $('#marca-modal').modal('show');
        });
    });

    // Handle Form Submission (Create & Update)
    $('#marca-form').on('submit', function(e) {
        e.preventDefault();
        $('.form-control, .custom-file-input').removeClass('is-invalid');

        let id = $('#marca-id').val();
        let url = id ? '/marca/' + id : '/marca';
        let formData = new FormData(this);

        if (id) {
            formData.append('_method', 'PUT'); // Laravel spoofing for PUT with FormData
        }

        $.ajax({
            url: url,
            method: 'POST', // Siempre POST para enviar FormData
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#marca-modal').modal('hide');
                let marca = response.marca;
                let logoHtml = marca.logo 
                    ? `<img src="/storage/${marca.logo}" alt="Logo" width="50" style="border-radius: 5px;">` 
                    : `<span class="badge badge-secondary">Sin Logo</span>`;
                
                // Formatear fechas simulando el formato d/m/Y H:i
                let createdDate = marca.created_at ? new Date(marca.created_at).toLocaleString('es-ES', {day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute:'2-digit'}) : '';
                let updatedDate = marca.updated_at ? new Date(marca.updated_at).toLocaleString('es-ES', {day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute:'2-digit'}) : '';
                    
                let newRow = `
                    <tr id="marca-${marca.id}">
                        <td>${logoHtml}</td>
                        <td>${marca.marca}</td>
                        <td>${marca.descripcion || ''}</td>
                        <td>${createdDate}</td>
                        <td>${updatedDate}</td>
                        <td>
                            <div class="d-flex justify-content-center">
                                <button data-id="${marca.id}" class="btn btn-sm btn-light border rounded mx-1 edit-marca-btn" title="Editar">
                                    <i class="fas fa-edit text-warning"></i>
                                </button>
                                <button data-id="${marca.id}" class="btn btn-sm btn-light border rounded mx-1 delete-marca-btn" title="Eliminar">
                                    <i class="fas fa-trash text-danger"></i>
                                </button>
                            </div>
                        </td>
                    </tr>`;

                if (id) {
                    // Remover fila existente y agregar la nueva para que DataTables actualice su caché
                    table.row($('#marca-' + id)).remove();
                    table.row.add($(newRow)).draw();
                } else {
                    // Agregar nueva fila a DataTables
                    table.row.add($(newRow)).draw();
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Éxito',
                    text: response.success,
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            error: function(response) {
                let errors = response.responseJSON.errors;
                if (errors.logo) {
                    $('#logo').addClass('is-invalid');
                    $('#logo-error').text(errors.logo[0]).css('display', 'block');
                } else {
                    $('#logo-error').css('display', 'none');
                }
                if (errors.marca) {
                    $('#marca').addClass('is-invalid');
                    $('#marca-error').text(errors.marca[0]);
                }
                if (errors.descripcion) {
                    $('#descripcion').addClass('is-invalid');
                    $('#descripcion-error').text(errors.descripcion[0]);
                }
            }
        });
    });

    // Handle Delete
    $('#marcas-table').on('click', '.delete-marca-btn', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: '¿Estás seguro?',
            text: "¡No podrás revertir esto!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/marca/' + id,
                    method: 'DELETE',
                    success: function(response) {
                        // Remover la fila de DataTables visualmente
                        table.row($('#marca-' + id)).remove().draw();
                        
                        Swal.fire({
                            icon: 'success',
                            title: '¡Eliminado!',
                            text: response.success,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function() {
                        Swal.fire(
                            'Error',
                            'Hubo un problema al eliminar la marca.',
                            'error'
                        );
                    }
                });
            }
        });
    });
});
</script>
@stop
