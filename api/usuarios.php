<?php 
    session_start();
    require_once '../config/conexion.php';
    $accion = $_REQUEST['accion'];
    
    if ($_SESSION['sesion_iniciada'] == 1) {
        if ($accion == 'leer') {
            $out = []; 
            $res = $conn->query("SELECT * FROM usuarios");
            while($row = $res->fetch_assoc()){
                $row['acciones'] = "<button class='btn btn-warning btn-sm btnEditar' data-id_usuario='".$row['id_usuario']."' data-nombre_usuario='".$row['nombre_usuario']."' data-email='".$row['email']."' data-telefono='".$row['telefono']."'>Editar</button> <button class='btn btn-danger btn-sm btnEliminar' data-id_usuario='".$row['id_usuario']."'>Eliminar</button>"; 
                $out[] = $row;
            }
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($out);
            exit;
            
        }
        
        if ($accion == 'registrar') {
            $nombre = $_POST['nombre_usuario'];
            $email = $_POST['email'];
            $telefono = $_POST['telefono'];
            $id_rol = $_POST['id_rol'];
            $contrasenia = $_REQUEST['contrasena'];

            $validar_existencia = "SELECT * FROM usuarios WHERE email = '$email' ";
            $result = $conn->query($validar_existencia);
            if($result->num_rows > 0){
                echo "existe";
            }else{
                $sql = "INSERT INTO usuarios (id_rol, nombre_usuario, email, telefono, password, fecha_creacion)
                    VALUES ('$id_rol', '$nombre', '$email', '$telefono', '$contrasenia', NOW())";
                $conn->query($sql);
                echo "exito";
            }

            
        }
        if ($accion == "editar"){
            $id_usuario = $_REQUEST['id_usuario'];
            $nombre_usuario = $_REQUEST['nombre_usuario'];
            $email = $_REQUEST['email'];
            $telefono = $_REQUEST['telefono'];

            $sql = "UPDATE usuarios SET nombre_usuario = '$nombre_usuario', email='$email', telefono = '$telefono' WHERE id_usuario = $id_usuario";
            if ($conn->query($sql)) {
                echo "exito";
            }else{
                echo "error";
            }   
        }

        if ($accion == "eliminar") {
            $id = $_REQUEST['id_usuario'];
            $sql = "DELETE FROM usuarios WHERE id_usuario=$id";
            $conn->query($sql);
        }
    }
?>