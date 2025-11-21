<?php

require_once "models/Producto.php"; 

class InventarioController {

    
    public function index() {
        

        $producto = new Producto();
        
        $result = $producto->getAll(); 

        require_once "views/layout/header.php";
        
        require_once "views/inventario/index.php"; 
        require_once "views/layout/footer.php";
    }

}
?>