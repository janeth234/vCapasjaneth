<?php
    require_once '../datos/DB.php';
    require_once '../entidades/Cliente.php';
    require_once '../interfaces/ICliente.php';
    class LCliente implements ICliente{
        public function cargar(){
            $db=new DB(); 
            $cn=$db->conectar(); 
            $sql="select * from cliente"; 
            $ps=$cn->prepare($sql); 
            $ps->execute(); 
            $filas=$ps->fetchAll(); 
            $cliente= array(); 
            foreach($filas as $Cl){ 
                $clit=new Cliente(); 
                $clit->setIdCliente($Cl[0]);
                $clit->setNombres($Cl[1]);
                $clit->setApellidos($Cl[2]);
                $clit->setDni($Cl[3]);
                array_push($clientes, $clit); 
            }
            return $clientes; 
        }

        public function guardar(Cliente $cliente){
            $db=new DB();
            $cn=$db->conectar();
            $sql="insert into cliente (nombres, apellidos, dni) values (:nom, :ape, :dni)";
            $ps=$cn->prepare($sql);
            $ps->bindParam(':nom', $cliente->getNombres());
            $ps->bindParam(':ape', $cliente->getApellidos());
            $ps->bindParam(':dni', $cliente->getDni());
            $ps->execute();
        }
        public function actualizar(Cliente $cliente){
    $db = new DB();
    $cn = $db->conectar();
    $sql = "UPDATE cliente SET nombres = :nom, apellidos = :ape, dni = :dni WHERE idCliente = :id";
    $ps = $cn->prepare($sql);

    $nom = $cliente->getNombres();
    $ape = $cliente->getApellidos();
    $dni = $cliente->getDni();
    $id = $cliente->getIdCliente();

    $ps->bindParam(':nom', $nom);
    $ps->bindParam(':ape', $ape);
    $ps->bindParam(':dni', $dni);
    $ps->bindParam(':id', $id);

    $ps->execute();
}

        public function eliminar($id){
            $db = new DB();
            $cn = $db->conectar();
            $sql = "DELETE FROM cliente WHERE idCliente = :id";
            $ps = $cn->prepare($sql);
            $ps->bindParam(':id', $id);
            $ps->execute();
    }
    }
?>