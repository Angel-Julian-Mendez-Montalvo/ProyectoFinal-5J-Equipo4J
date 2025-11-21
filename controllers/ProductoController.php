<?php
require_once "models/Producto.php";

class ProductoController {

    public function index() {
        $producto = new Producto();
        $result = $producto->getAll();

        require_once "views/layout/header.php";
        require_once "views/productos/index.php";
        require_once "views/layout/footer.php";
    }

    public function create() {
        $producto = new Producto();
        
        if ($_POST) {
            $producto->Nombre = $_POST['Nombre'];
            $producto->Precio = $_POST['Precio'];
            $producto->Stock = $_POST['Stock'];
            $producto->Codigo_Postal = $_POST['Codigo_Postal'];
            $producto->Descripcion = $_POST['Descripcion'];

            $producto->Id_Empleado = 1;

            if ($producto->create()) {
                header("Location: index.php?controller=Producto&action=index");
            } else {
                 die("Error al guardar el producto.");
            }
        } else {
            
            $codigos_postales = $producto->getCodigosPostales();
            
            require_once "views/layout/header.php";
            include "views/productos/create.php";
            require_once "views/layout/footer.php";
        }
    }

    public function edit() {
        $producto = new Producto();
        
        if ($_POST) {
            $producto->Id_Producto = $_POST['Id_Producto'];
            $producto->Nombre = $_POST['Nombre'];
            $producto->Precio = $_POST['Precio'];
            $producto->Stock = $_POST['Stock'];
            $producto->Codigo_Postal = $_POST['Codigo_Postal'];
            $producto->Descripcion = $_POST['Descripcion'];

            $producto->Id_Empleado = 1;

            if ($producto->update()) {
                header("Location: index.php?controller=Producto&action=index");
            } else {
                 die("Error al actualizar el producto."); 
            }
        } else {
            $id_a_editar = $_GET['id'];
            $producto->getById($id_a_editar);
            
            $codigos_postales = $producto->getCodigosPostales();
            
            require_once "views/layout/header.php";
            include "views/productos/edit.php";
            require_once "views/layout/footer.php";
        }
    }

    public function delete() {
        $producto = new Producto();
        if (isset($_GET['id'])) {
            if (!$producto->delete($_GET['id'])) {
                die("Error al eliminar el producto.");
            }
        }
        header("Location: index.php?controller=Producto&action=index");
    }
}
?>