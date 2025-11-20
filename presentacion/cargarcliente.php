<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/estilos.css">
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Módulo de Clientes</h1>
        <hr>
        <a href="guardarcliente.php">Crear Nuevo</a>
        <?php
            require_once '../entidades/Cliente.php';
            require_once '../interfaces/ICliente.php';
            require_once '../logica/LCliente.php';
            $log=new LCliente();
            $cliente= $log->cargar();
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
                    foreach($clientes as $clit){
                ?> 
                <tr>
                    <td><?=$clit->getIdCliente()?></td>
                    <td><?=$clit->getNombre()?></td>
                    <td><?=$clit->getDescripcion()?></td>

                    <td><a href="modificarcliente.php">Modificar</a></td>
                    <td><a href="borrarcliente.php?idclit=<?= $clit->getIdCliente() ?>">Borrar</a></td>
                </tr>
                <?php
                    }       
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>