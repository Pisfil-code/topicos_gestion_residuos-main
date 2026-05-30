<div class="form-group">
    {!! Form::label('nombre', 'Nombre') !!}
    {!! Form::text('nombre', null, [
        'class' => 'form-control',
        'placeholder' => 'Ej: Hilux SR5, Corolla Cross',
        'required',
    ]) !!}
    <div class="invalid-feedback d-block" id="error-nombre"></div>
</div>

<div class="form-group">
    {!! Form::label('codigo', 'Código') !!}
    {!! Form::text('codigo', null, [
        'class' => 'form-control',
        'placeholder' => 'Se generará automáticamente',
        'readonly',
    ]) !!}
    <div class="invalid-feedback d-block" id="error-codigo"></div>
</div>

<div class="form-group">
    {!! Form::label('marca_id', 'Marca') !!}
    {!! Form::select('marca_id', $marcas->pluck('marca', 'id'), null, [
        'class' => 'form-control',
        'placeholder' => 'Seleccione una marca',
        'required',
    ]) !!}
    <div class="invalid-feedback d-block" id="error-marca_id"></div>
</div>

<div class="form-group">
    {!! Form::label('descripcion', 'Descripción') !!}
    {!! Form::textarea('descripcion', null, [
        'class' => 'form-control',
        'placeholder' => 'Descripción del modelo',
        'rows' => 3,
    ]) !!}
    <div class="invalid-feedback d-block" id="error-descripcion"></div>
</div>

<script>
    (function() {
        var nombreInput = document.getElementById('nombre');
        var codigoInput = document.getElementById('codigo');

        if (!nombreInput || !codigoInput) {
            return;
        }

        var updateCodigo = function() {
            var value = (nombreInput.value || '').trim().replace(/\s+/g, ' ');
            var parts = value.split(' ');
            var firstWord = (parts[0] || '').substring(0, 3).toLowerCase();
            var secondWord = (parts[1] || parts[0] || '').toUpperCase();

            codigoInput.value = value ? (secondWord + '-' + firstWord) : '';
        };

        nombreInput.addEventListener('input', updateCodigo);
        updateCodigo();
    })();
</script>