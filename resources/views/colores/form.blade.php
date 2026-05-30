<div class="form-group">
    {!! Form::label('nombre', 'Nombre') !!}
    {!! Form::text('nombre', null, [
        'class' => 'form-control',
        'placeholder' => 'Nombre del color',
        'required',
    ]) !!}
    <div class="invalid-feedback d-block" id="error-nombre"></div>
</div>

<div class="form-group">
    {!! Form::label('rgb_code', 'Código RGB') !!}
    {!! Form::text('rgb_code', null, [
        'class' => 'form-control',
        'placeholder' => 'Ej: 230, 25, 75',
        'required',
    ]) !!}
    <div class="invalid-feedback d-block" id="error-rgb_code"></div>
</div>

<div class="form-group">
    {!! Form::label('descripcion', 'Descripción') !!}
    {!! Form::textarea('descripcion', null, [
        'class' => 'form-control',
        'placeholder' => 'Descripción del color',
    ]) !!}
    <div class="invalid-feedback d-block" id="error-descripcion"></div>
</div>
