<?php

require_once "models/Empleado.php";

class EmpleadoController {

    public function index() {
        $empleado = new Empleado();
        $result = $empleado->getAll();
        require_once "views/layout/header.php";
        require_once "views/empleados/index.php"; 
        require_once "views/layout/footer.php";
    }
}
?>