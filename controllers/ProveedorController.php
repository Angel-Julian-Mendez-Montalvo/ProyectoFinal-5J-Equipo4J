<?php
require_once "models/Proveedor.php";

class ProveedorController {

    public function index() {
        $proveedor = new Proveedor();
        $result = $proveedor->getAll();
        $msg = isset($_GET['msg']) ? $_GET['msg'] : null;
        require_once "views/layout/header.php";
        require_once "views/proveedores/index.php"; 
        require_once "views/layout/footer.php";
    }

    public function create() {
        $proveedor = new Proveedor();
        
        $productos = $proveedor->getProductosAux(); 

        $error_msg = isset($_GET['error']) ? htmlspecialchars(urldecode($_GET['error'])) : null;
        
        require_once "views/layout/header.php";
        include "views/proveedores/create.php";
        require_once "views/layout/footer.php";
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $proveedor = new Proveedor();
            
            $proveedor->Nombre               = trim($_POST['Nombre']);
            $proveedor->e_mail               = $_POST['e_mail'];
            $proveedor->Telefono             = $_POST['Telefono'];
            $proveedor->Direccion            = $_POST['Direccion'];
            
            $proveedor->Id_Producto_Relacion = $_POST['Id_Producto'];
            $proveedor->Precio_Compra        = $_POST['Precio_Compra'];
            
            if ($proveedor->create()) {
                header("Location: index.php?controller=Proveedor&action=index&msg=success");
                exit();
            } else {
                $error_msg = $proveedor->error_message;
                
                header("Location: index.php?controller=Proveedor&action=create&error=" . urlencode($error_msg));
                exit();
            }
        }
        header("Location: index.php?controller=Proveedor&action=create");
        exit();
    }

    public function edit() {
        $proveedor = new Proveedor();
        
        if ($_POST) {
            $proveedor->Id_Proveedor = $_POST['Id_Proveedor'];
            $proveedor->Nombre = $_POST['Nombre'];
            $proveedor->e_mail = $_POST['e_mail'];
            $proveedor->Telefono = $_POST['Telefono'];
            $proveedor->Direccion = $_POST['Direccion'];
            
            if ($proveedor->update()) {
                header("Location: index.php?controller=Proveedor&action=index&msg=updated");
            } else { 
                $error_msg = $proveedor->error_message;
                header("Location: index.php?controller=Proveedor&action=edit&id=" . $_POST['Id_Proveedor'] . "&error=" . urlencode($error_msg));
                exit();
            }
        } else {
            $id_a_editar = $_GET['id'];
            $data = $proveedor->getById($id_a_editar);
            $productos = $proveedor->getProductosAux(); 
            require_once "views/layout/header.php";
            include "views/proveedores/edit.php";
            require_once "views/layout/footer.php";
        }
    }

    public function delete() {
        $proveedor = new Proveedor();
        if (isset($_GET['id'])) {
            if ($proveedor->delete($_GET['id'])) {
                header("Location: index.php?controller=Proveedor&action=index&msg=deleted");
            } else { 
                $error_msg = $proveedor->error_message;
                header("Location: index.php?controller=Proveedor&action=index&error=" . urlencode($error_msg));
            }
        }
        exit();
    }
}