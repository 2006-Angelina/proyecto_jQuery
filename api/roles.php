<?php 
session_start();
require_once '../config/conexion.php';
$accion = $_REQUEST['accion'];

if ($_SESSION['sesion_iniciada'] == 1) {

    if ($accion == 'leer') {
        $out = []; 
        $res = $conn->query("SELECT * FROM roles");
        while($row = $res->fetch_assoc()){
            $row['acciones'] = "<button class='btn btn-warning btn-sm btnEditarRol' data-id_rol='".$row['id_rol']."' data-nombre_rol='".$row['nombre_rol']."' data-descripcion='".$row['descripcion']."'>Editar</button><button class='btn btn-danger btn-sm btnEliminarRol' data-id_rol='".$row['id_rol']."'>Eliminar</button>";
            $out[] = $row;
        }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($out);
        exit;
    }

    // Registrar rol
    if ($accion == 'registrar') {
        $nombre_rol = $_POST['nombre_rol'];
        $descripcion = $_POST['descripcion'];

        $validar_existencia = "SELECT * FROM roles WHERE nombre_rol = '$nombre_rol'";
        $result = $conn->query($validar_existencia);
        if($result->num_rows > 0){
            echo "existe";
            
        }else{
            $sql = "INSERT INTO roles (nombre_rol, descripcion)
                    VALUES ('$nombre_rol', '$descripcion')";
            $conn->query($sql);
            echo "exito";
        }
    }

    //  Editar rol
    if ($accion == "editar") {
        $id_rol = $_REQUEST['id_rol'];
        $nombre_rol = $_REQUEST['nombre_rol'];
        $descripcion = $_REQUEST['descripcion'];

        $sql = "UPDATE roles SET nombre_rol = '$nombre_rol', descripcion='$descripcion'
                WHERE id_rol = $id_rol";
        if ($conn->query($sql)) {
            echo "exito";
        }else{
            echo "error";
        }   
    }

    // Eliminar rol
    if ($accion == "eliminar") {
        $id = $_REQUEST['id_rol'];
        $sql = "DELETE FROM roles WHERE id_rol=$id";
        $conn->query($sql);
    }
}
?>

