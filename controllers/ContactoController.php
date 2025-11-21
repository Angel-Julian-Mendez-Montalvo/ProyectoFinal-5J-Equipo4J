<?php

class ContactoController {

    public function index() {
        require_once "views/layout/header.php";
        require_once "views\Contacto\index.php"; 
        require_once "views/layout/footer.php";
    }

}
?>