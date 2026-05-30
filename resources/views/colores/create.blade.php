{!! Form::open(['route' => 'colores.store']) !!}
@include('colores.form')
<button type="submit" class="btn btn-success btn-sm"><i class="fas fa-save"></i> Guardar</button>
<button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Cerrar</button>
{!! Form::close() !!}
