{!! Form::model($color, ['route' => ['colores.update', $color], 'method' => 'put']) !!}
@include('colores.form')
<button type="submit" class="btn btn-success btn-sm"><i class="fas fa-pen"></i> Actualizar</button>
<button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Cerrar</button>
{!! Form::close() !!}
