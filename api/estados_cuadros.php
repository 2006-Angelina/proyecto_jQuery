<?php 
    session_start();
    require_once '../config/conexion.php';
    $accion = $_REQUEST['accion'];

    if ($_SESSION['sesion_iniciada'] == 1) {

        // Leer estados
        if ($accion == 'leer') {
            if ($accion == 'leer') {
                $out = []; 
                $res = $conn->query("SELECT * FROM estados_cuadros");
                while($row = $res->fetch_assoc()){
                    $row['acciones'] = " <button class='btn btn-warning btn-sm btnEditarEstadoCuadro' data-id_estado_cuadros='".$row['id_estado_cuadros']."' data-nombre='".$row['nombre']."' data-descripcion='".$row['descripcion']."'>Editar</button><button class='btn btn-danger btn-sm btnEliminarEstadoCuadro' data-id_estado_cuadros='".$row['id_estado_cuadros']."'>Eliminar</button>";
                    $out[] = $row;
                }
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode($out);
                exit;
            }
        }

        // Registrar estado
        if ($accion == 'registrar') {
            $nombre = $_POST['nombre'];
            $descripcion = $_POST['descripcion'];

            $validar = $conn->query("SELECT * FROM estados_cuadros WHERE nombre = '$nombre'");
            if ($validar->num_rows > 0) {
                echo "existe";
            } else {
                $sql = "INSERT INTO estados_cuadros (nombre, descripcion) VALUES ('$nombre', '$descripcion')";
                $conn->query($sql);
                echo "exito";
            }
        }

        // Editar estado
        if ($accion == "editar") {
            $id_estado_cuadros = $_REQUEST['id_estado_cuadros'];
            $nombre = $_REQUEST['nombre'];
            $descripcion = $_REQUEST['descripcion'];

            $sql = "UPDATE estados_cuadros SET nombre='$nombre', descripcion='$descripcion' WHERE id_estado_cuadros=$id_estado_cuadros";
            if ($conn->query($sql)) {
                echo "exito";
            } else {
                echo "error";
            }
        }

        // Eliminar estado
        if ($accion == "eliminar") {
            $id = $_REQUEST['id_estado_cuadros'];
            $conn->query("DELETE FROM estados_cuadros WHERE id_estado_cuadros=$id");
        }
    }
?>