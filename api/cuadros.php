<?php 
session_start();
require_once '../config/conexion.php';
$accion = $_REQUEST['accion'];

if ($_SESSION['sesion_iniciada'] == 1) {

    // Leer cuadros
    if ($accion == 'leer') {
        $out = []; 
        $res = $conn->query("SELECT * FROM cuadros");

        while($row = $res->fetch_assoc()){
            $row['acciones'] = " <button class='btn btn-warning btn-sm btnEditarCuadro' data-id_cuadro='".$row['id_cuadro']."' data-titulo='".$row['titulo']."' data-anio='".$row['anio']."' data-tecnica='".$row['tecnica']."' data-dimensiones='".$row['dimensiones']."' data-descripcion='".$row['descripcion']."' data-precio='".$row['precio']."'>Editar</button><button class='btn btn-danger btn-sm btnEliminarCuadro' data-id_cuadro='".$row['id_cuadro']."'>Eliminar</button>";
            $out[] = $row;
        }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($out);
        exit;
    }
    // Registrar cuadro
    if ($accion == 'registrar') {
        $id_pintor = $_POST['id_pintor'];
        $id_estado = $_POST['id_estado'];
        $titulo = $_POST['titulo'];
        $anio = $_POST['anio'];
        $tecnica = $_POST['tecnica'];
        $dimensiones = $_POST['dimensiones'];
        $descripcion = $_POST['descripcion'];
        $precio = $_POST['precio'];

        // Validar titulo
        $valTitulo = $conn->query("SELECT * FROM cuadros WHERE titulo = '$titulo' AND id_pintor = '$id_pintor' ");
        if ($valTitulo->num_rows > 0) {
            echo "no_valido_titulo";
            exit;

        }

        $sql = "INSERT INTO cuadros (id_pintor, id_estado, titulo, anio, tecnica, dimensiones, descripcion, precio)
                VALUES ('$id_pintor', '$id_estado', '$titulo', '$anio', '$tecnica', '$dimensiones', '$descripcion', '$precio')";
        if ($conn->query($sql)) {
            echo "exito";
        }
    }

    // Editar cuadro
    if ($accion == "editar") {
        $id_cuadro = $_REQUEST['id_cuadro'];
        $titulo = $_REQUEST['titulo'];
        $anio = $_REQUEST['anio'];
        $tecnica = $_REQUEST['tecnica'];
        $dimensiones = $_REQUEST['dimensiones'];
        $descripcion = $_REQUEST['descripcion'];
        $precio = $_REQUEST['precio'];

        $sql = "UPDATE cuadros SET titulo='$titulo', anio='$anio', tecnica='$tecnica',
                dimensiones='$dimensiones', descripcion='$descripcion', precio='$precio'
                WHERE id_cuadro=$id_cuadro";
        if ($conn->query($sql)) {
            echo "exito";
        } else {
            echo "error";
        }
    }

    // Eliminar cuadro
    if ($accion == "eliminar") {
        $id = $_REQUEST['id_cuadro'];
        $conn->query("DELETE FROM cuadros WHERE id_cuadro=$id");
    }
}
?>