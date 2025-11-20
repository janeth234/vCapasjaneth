<?php
require_once '../entidades/Categoria.php';
require_once '../interfaces/ICategoria.php';
require_once '../logica/LCategoria.php';

if ($_POST) {
    $catg = new categoria();
    $catg->setIdCategoria($_POST['txtId']);
    $catg->setNombre($_POST['txtNom']);
    $catg->setIdfamilia($_POST['txtDes']);

    $log = new LCategoria();
    $log->actualizar($catg);

    header("Location: cargarCategorias.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
    
<head>
    <title>Modificar Categoria</title>
</head>
<body>
<h1>Modificar Categoria</h1>
<link rel="stylesheet" href="../css/estilos.css">
<hr>

<form action="" method="post">
    <input type="number" name="txtId" placeholder="Ingrese ID de categoria" required><br>
    <input type="text" name="txtNom" placeholder="Nuevo Nombre" required><br>
    <input type="text" name="txtDes" placeholder="Nueva Descripción" required><br><br>
    <input type="submit" value="Modificar">
</form>

</body>
</html>