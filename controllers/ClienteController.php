<?php

require_once "models/Cliente.php";

class ClienteController {

    public function index() {
        $cliente = new Cliente();
        $result = $cliente->getAll();
        require_once "views/layout/header.php";
        require_once "views/clientes/index.php"; 
        require_once "views/layout/footer.php";
    }

    public function create() {
        if ($_POST) {
            $cliente = new Cliente();
            $cliente->Nombre = $_POST['Nombre'];
            $cliente->Direccion = $_POST['Direccion'];
            $cliente->Codigo_Postal = $_POST['Codigo_Postal'];
            $cliente->Telefono = $_POST['Telefono'];
            $cliente->e_mail = $_POST['e_mail'];

            if ($cliente->create()) {
                header("Location: index.php?controller=Cliente&action=index");
            } else {
                die("Error al guardar el cliente.");
            }
        } else {
            require_once "views/layout/header.php";
            include "views/clientes/create.php"; 
            require_once "views/layout/footer.php";
        }
    }

    public function edit() {
        $cliente = new Cliente();
        if ($_POST) {
            $cliente->Id_Clientes = $_POST['Id_Clientes']; 
            $cliente->Nombre = $_POST['Nombre'];
            $cliente->Direccion = $_POST['Direccion'];
            $cliente->Codigo_Postal = $_POST['Codigo_Postal'];
            $cliente->Telefono = $_POST['Telefono'];
            $cliente->e_mail = $_POST['e_mail'];

            if ($cliente->update()) {
                header("Location: index.php?controller=Cliente&action=index");
            } else {
                die("Error al actualizar el cliente.");
            }
        } else {
            $id_a_editar = $_GET['id'];
            $cliente->getById($id_a_editar); 
            require_once "views/layout/header.php";
            include "views/clientes/edit.php"; 
            require_once "views/layout/footer.php";
        }
    }

    public function delete() {
        $cliente = new Cliente();
        if (isset($_GET['id'])) {
            if (!$cliente->delete($_GET['id'])) {
                die("Error al eliminar el cliente.");
            }
        }
        header("Location: index.php?controller=Cliente&action=index");
    }
}
?>