{!! Form::model($modelo, ['route' => ['modelos.update', $modelo], 'method' => 'put']) !!}
    @include('modelos.form')
    <div class="modal-footer px-0 pb-0">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-primary">Actualizar</button>
    </div>
{!! Form::close() !!}