<!-- Modal Agregar Cuadro -->
<div class="modal fade" id="modalAgregarCuadros" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="formAgregarCuadro">
        <div class="modal-header">
          <h5 class="modal-title">Agregar Cuadro</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <?php 
          require_once '../config/conexion.php'; 
          $pintores = $conn->query("SELECT * FROM usuarios WHERE id_rol = 3");
          $estados = $conn->query("SELECT * FROM estados_cuadros WHERE id_estado_cuadros != 2");
          ?>

          <label>Pintor:</label>
          <select name="id_pintor" class="form-control mb-2" required>
            <option value="">Seleccione un pintor</option>
            <?php while($p = $pintores->fetch_assoc()) { ?>
              <option value="<?= $p['id_usuario'] ?>"><?= $p['nombre_usuario'] ?></option>
            <?php } ?>
          </select>

          <label>Estado del cuadro:</label>
          <select name="id_estado" class="form-control mb-2" required>
            <option value="">Seleccione un estado</option>
            <?php while($e = $estados->fetch_assoc()) { ?>
              <option value="<?= $e['id_estado_cuadros'] ?>"><?= $e['nombre'] ?></option>
            <?php } ?>
          </select>

          <input type="text" name="titulo" class="form-control mb-2" placeholder="Título del cuadro" required>
          <input type="number" name="anio" class="form-control mb-2" placeholder="Año" required>
          <input type="text" name="tecnica" class="form-control mb-2" placeholder="Técnica usada" required>
          <input type="text" name="dimensiones" class="form-control mb-2" placeholder="Dimensiones" required>
          <textarea name="descripcion" class="form-control mb-2" placeholder="Descripción" required></textarea>
          <input type="number" step="0.01" name="precio" class="form-control mb-2" placeholder="Precio" required>

          <input type="hidden" name="accion" value="registrar">
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Editar Cuadro -->
<div class="modal fade" id="modalEditarCuadros" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="formEditarCuadro">
        <input type="hidden" name="id_cuadro" id="editIdCuadro">

        <div class="modal-header">
          <h5 class="modal-title">Editar Cuadro</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <label>Título:</label>
          <input type="text" name="titulo" id="editTitulo" class="form-control mb-2" required>

          <label>Año:</label>
          <input type="number" name="anio" id="editAnio" class="form-control mb-2" required>

          <label>Técnica:</label>
          <input type="text" name="tecnica" id="editTecnica" class="form-control mb-2" required>

          <label>Dimensiones:</label>
          <input type="text" name="dimensiones" id="editDimensiones" class="form-control mb-2" required>

          <label>Descripción:</label>
          <textarea name="descripcion" id="editDescripcion" class="form-control mb-2" required></textarea>

          <label>Precio:</label>
          <input type="number" step="0.01" name="precio" id="editPrecio" class="form-control mb-2" required>

          <input type="hidden" name="accion" value="editar">
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Actualizar</button>
        </div>
      </form>
    </div>
  </div>
</div>
