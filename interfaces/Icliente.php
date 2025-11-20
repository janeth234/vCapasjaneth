<?php
    require_once '../entidades/Cliente.php';
    interface ICliente{
        
        public function cargar();
        public function guardar(Cliente $cliente);
    }
?>