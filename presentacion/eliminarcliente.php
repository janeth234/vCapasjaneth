<?php
require_once '../logica/LCliente.php';

if(isset($_GET['idclit'])){
    $id = $_GET['idclit'];

    $log = new LCliente();
    $log->eliminar($id);
    header("Location: cargarclientes.php");
    exit;
} else {
    echo "No se recibió ID";
}
?>