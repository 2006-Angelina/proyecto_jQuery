<!-- Modal Agregar -->
  <div class="modal fade" id="modalAgregarUsuarios" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <form id="formAgregarUsuario" >
          <div class="modal-header">
            <h5 class="modal-title">Agregar Usuario</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <?php 
          require_once '../config/conexion.php'; 
          $sql = "SELECT * FROM roles";
            $result = $conn->query($sql);
          ?>
          <div class="modal-body">
            <input type="text" name="nombre_usuario" placeholder="Nombre" required>
            <label>Rol</label>
            <select name="id_pintor" class="form-control mb-2" required>
              <option value="">Seleccione un rol</option>
              <?php while($row = $result->fetch_assoc()) { ?>
                <option value="<?= $row['id_rol'] ?>"><?= $row['nombre_rol'] ?></option>
              <?php } ?>
            </select><br>
            <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
            <input type="text" name="telefono" class="form-control mb-2" placeholder="Telefono" required>
            <input type="password" name="contrasena" class="form-control mb-2" placeholder="Contraseña" required>
            <input type="password" name="confirmacion" class="form-control mb-2" placeholder="Confirmación contraseña" required>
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
  <div class="modal fade" id="modalEditarUsuarios" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <form id="formEditarUsuario">
          <input type="hidden" name="id_usuario" id="editId">
          <div class="modal-header">
            <h5 class="modal-title">Editar Usuario</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="text" name="nombre_usuario" id="editNombre_usuario" class="form-control mb-2" required>
            <input type="email" name="email" id="editEmail" class="form-control mb-2" required>
            <input type="text" name="telefono" id="editTelefono" class="form-control mb-2" required>
            <input type="hidden" name="accion" id="accion" value="editar"/>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Actualizar</button>
          </div>
        </form>
      </div>
    </div>
  </div>