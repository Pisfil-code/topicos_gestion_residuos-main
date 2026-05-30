<div class="form-group">
    {!! Form::label('tipo_vehiculo', 'Tipo de Vehículo') !!}
    {!! Form::text('tipo_vehiculo', null, [
        'class' => 'form-control',
        'placeholder' => 'Ej: Automóvil, Camioneta, Motocicleta',
        'required',
    ]) !!}
    <div class="invalid-feedback d-block" id="error-tipo_vehiculo"></div>
</div>

<div class="form-group">
    {!! Form::label('abreviatura', 'Abreviatura') !!}
    {!! Form::text('abreviatura', null, [
        'class' => 'form-control',
        'placeholder' => 'Ej: AUTO, CAM, MOTO',
        'required',
    ]) !!}
    <div class="invalid-feedback d-block" id="error-abreviatura"></div>
</div>

<div class="form-group">
    {!! Form::label('descripcion', 'Descripción') !!}
    {!! Form::textarea('descripcion', null, [
        'class' => 'form-control',
        'placeholder' => 'Descripción del tipo de vehículo',
        'rows' => 3,
    ]) !!}
    <div class="invalid-feedback d-block" id="error-descripcion"></div>
</div>