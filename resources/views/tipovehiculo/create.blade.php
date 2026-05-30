<div class="modal-header" style="background-color: #1f3a6b;">
    <h5 class="modal-title text-white">
        <i class="fas fa-plus-circle mr-2"></i> Nuevo Tipo de Vehículo
    </h5>
    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">
    <form id="form-create-tipovehiculo">
        @csrf
        <div class="form-group">
            <label for="tipo_vehiculo">Tipo de Vehículo <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="tipo_vehiculo" name="tipo_vehiculo" 
                   placeholder="Ej: Automóvil, Camioneta, Motocicleta">
            <div class="invalid-feedback" id="error-tipo_vehiculo"></div>
        </div>

        <div class="form-group">
            <label for="abreviatura">Abreviatura <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="abreviatura" name="abreviatura" 
                   placeholder="Ej: AUTO, CAM, MOTO">
            <div class="invalid-feedback" id="error-abreviatura"></div>
        </div>

        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" rows="3" 
                      placeholder="Descripción del tipo de vehículo"></textarea>
            <div class="invalid-feedback" id="error-descripcion"></div>
        </div>
    </form>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">
        <i class="fas fa-times mr-1"></i> Cancelar
    </button>
    <button type="button" class="btn btn-primary" id="btn-guardar-crear">
        <i class="fas fa-save mr-1"></i> Guardar
    </button>
</div>