<!-- Modal Agregar -->
<div class="modal fade" id="modalAgregarEstadoCuadros" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formAgregarEstadoCuadro">
                <div class="modal-header">
                    <h5 class="modal-title">Agregar Estado de Cuadro</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="nombre" class="form-control mb-2" placeholder="Nombre del estado" required>
                    <textarea name="descripcion" class="form-control mb-2" placeholder="Descripción" required></textarea>
                    <input type="hidden" name="accion" value="registrar">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar -->
<div class="modal fade" id="modalEditarEstadoCuadros" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEditarEstadoCuadro">
                <input type="hidden" name="id_estado_cuadros" id="editIdEstadoCuadro">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Estado de Cuadro</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="nombre" id="editNombre" class="form-control mb-2" required>
                    <textarea name="descripcion" id="editDescripcion" class="form-control mb-2" required></textarea>
                    <input type="hidden" name="accion" value="editar">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>