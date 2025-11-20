<!DOCTYPE html>
<html lang="en">
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/estilos.css">
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Módulo de Categorias</h1>
        <hr>
        <a href="guardarcategoria.php">Crear Nuevo</a>
        <?php
            require_once '../entidades/Categoria.php';
            require_once '../interfaces/ICategoria.php';
            require_once '../logica/LCategoria.php';
            $log=new LCategoria();
            $categoria= $log->cargar();
        ?>
        <table border='1'>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($categorias as $catg){
                ?> 
                <tr>
                    <td><?=$catg->getIdCategoria()?></td>
                    <td><?=$catg->getNombre()?></td>
                    <td><?=$catg->getDescripcion()?></td>

                    <td><a href="modificarcategoria.php">Modificar</a></td>
                    <td><a href="borrarcategoria.php?idcatg=<?= $catg->getIdCategoria() ?>">Borrar</a></td>
                </tr>
                <?php
                    }       
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>