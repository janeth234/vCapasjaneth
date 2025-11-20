<?php
require_once '../logica/LCategoria.php';

if(isset($_GET['idcatg'])){
    $id = $_GET['idcatg'];

    $log = new LFamilia();
    $log->eliminar($id);
    header("Location: cargarcategorias.php");
    exit;
} else {
    echo "No se recibió ID";
}
?>