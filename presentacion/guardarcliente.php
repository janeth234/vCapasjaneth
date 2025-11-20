<!DOCTYPE html>
<html lang="en">
    <link rel="stylesheet" href="../css/estilos.css">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Inserción de Clientes</h1>
        <hr>
        <form action="" method="post">
            <input type="text" name="txtNom" placeHolder="Ingrese Nombre">
            <input type="text" name="txtDes" placeHolder="Ingrese Descripción">
            <br>
            <input type="submit" value="Guardar">
        </form>
    </div>
</body>
</html>

<?php
    require_once '../entidades/Cliente.php';
    require_once '../interfaces/ICliente.php';
    require_once '../logica/LCliente.php';
    if($_POST){
        $clit=new Cliente();
        $clit->setNombre($_POST['txtNom']);
        $clit->setDescripcion($_POST['txtDes']);
        $log=new LCliente();
        $log->guardar($clit);
        header('Location: cargarcliente.php');
    }
?>