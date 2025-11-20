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
        <h1>Inserción de Categorias</h1>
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
    require_once '../entidades/Categoria.php';
    require_once '../interfaces/ICategoria.php';
    require_once '../logica/LCategoria.php';
    if($_POST){
        $catg=new Categoria();
        $catg->setNombre($_POST['txtNom']);
        $catg->setDescripcion($_POST['txtDes']);
        $log=new LCategoria();
        $log->guardar($catg);
        header('Location: cargarcategoria.php');
    }
?>