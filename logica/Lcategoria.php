<?php
    require_once '../datos/DB.php';
    require_once '../entidades/Categoria.php';
    require_once '../interfaces/ICategoria.php';
    class LCategoria implements ICategoria{
        public function cargar(){
            $db=new DB(); 
            $cn=$db->conectar(); 
            $sql="select * from categoria"; 
            $ps=$cn->prepare($sql); 
            $ps->execute(); 
            $filas=$ps->fetchAll(); 
            $categorias= array(); 
            foreach($filas as $C){ 
                $cate=new Categoria();  
                $cate->setIdCategoria($C[0]);
                $cate->setNombre($C[1]);
                $cate->setIdFamilia($C[2]);
                array_push($categorias, $cate); 
            }
            return $categorias; 
        }

        public function guardar(Categoria $categoria){
            $db=new DB();
            $cn=$db->conectar();
            $sql="insert into categoria (nombre, idfamilia) values (:nom, :idfa)";
            $ps=$cn->prepare($sql);
            $ps->bindParam(':nom', $categoria->getNombre());
            $ps->bindParam(':idfa', $categoria->getIdFamilia());
            $ps->execute();
        }

        public function actualizar(Categoria $categoria){
            $db = new DB();
            $cn = $db->conectar();
            $sql = "UPDATE categoria SET nombre = :nom, idfamilia = :idfa WHERE idCategoria = :id";
            $ps = $cn->prepare($sql);
            $ps->bindParam(':nom', $categoria->getNombre());
            $ps->bindParam(':idfa', $categoria->getIdFamilia());
            $ps->bindParam(':id', $categoria->getIdCategoria());
            $ps->execute();
    }
        public function eliminar($id){
            $db = new DB();
            $cn = $db->conectar();
            $sql = "DELETE FROM categoria WHERE idCategoria = :id";
            $ps = $cn->prepare($sql);
            $ps->bindParam(':id', $id);
            $ps->execute();
    }
    }
?>