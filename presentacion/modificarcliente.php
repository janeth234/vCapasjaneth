<?php
require_once '../entidades/Cliente.php';
require_once '../interfaces/ICliente.php';
require_once '../logica/LCliente.php';

if ($_POST) {
    $clit = new Cliente();
    $clit->setIdCliente($_POST['txtId']);
    $clit->setNombre($_POST['txtNom']);
    $clit->setDescripcion($_POST['txtDes']);

    $log = new LCliente();
    $log->actualizar($clit);

    header("Location: cargarcliente.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Modificar Cliente</title>
</head>
<body>
<h1>Modificar Cliente</h1>
<link rel="stylesheet" href="../css/estilos.css">
<hr>

<form action="" method="post">
    <input type="number" name="txtId" placeholder="Ingrese ID de cliente" required><br>
    <input type="text" name="txtNom" placeholder="Nuevo Nombre" required><br>
    <input type="text" name="txtDes" placeholder="Nueva Descripción" required><br><br>
    <input type="submit" value="Modificar">
</form>

</body>
</html>