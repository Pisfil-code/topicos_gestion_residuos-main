<div class="modal-header" style="background-color: #1f3a6b;">
    <h5 class="modal-title text-white">
        <i class="fas fa-edit mr-2"></i> Editar Tipo de Vehículo
    </h5>
    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">
    <form id="form-edit-tipovehiculo">
        @csrf
        @method('PUT')
        <input type="hidden" id="edit_id" name="id">
        
        <div class="form-group">
            <label for="edit_tipo_vehiculo">Tipo de Vehículo <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="edit_tipo_vehiculo" name="tipo_vehiculo" 
                   placeholder="Ej: Automóvil, Camioneta, Motocicleta">
            <div class="invalid-feedback" id="error-edit-tipo_vehiculo"></div>
        </div>

        <div class="form-group">
            <label for="edit_abreviatura">Abreviatura <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="edit_abreviatura" name="abreviatura" 
                   placeholder="Ej: AUTO, CAM, MOTO">
            <div class="invalid-feedback" id="error-edit-abreviatura"></div>
        </div>

        <div class="form-group">
            <label for="edit_descripcion">Descripción</label>
            <textarea class="form-control" id="edit_descripcion" name="descripcion" rows="3" 
                      placeholder="Descripción del tipo de vehículo"></textarea>
            <div class="invalid-feedback" id="error-edit-descripcion"></div>
        </div>
    </form>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">
        <i class="fas fa-times mr-1"></i> Cancelar
    </button>
    <button type="button" class="btn btn-primary" id="btn-guardar-editar">
        <i class="fas fa-save mr-1"></i> Actualizar
    </button>
</div>