<?php
require_once "config/database.php";
require_once "models/Empleado.php";

class LoginController {

    public function index() {
        session_start();
        
        if (isset($_SESSION['usuario'])) {
            header("Location: index.php?controller=Producto&action=index");
            exit();
        }
        
        require_once "views/login/index.php";
    }

    public function authenticate() {
        session_start();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            try {
                $empleadoModel = new Empleado(); 
                
                $usuario = $_POST['usuario'];
                $contrasena_ingresada = $_POST['contrasena'];

                $empleadoData = $empleadoModel->verificarLogin($usuario);

                if ($empleadoData && password_verify($contrasena_ingresada, $empleadoData['Contrasena'])) {
                    
                    $_SESSION['id_empleado'] = $empleadoData['Id_Empleado'];
                    $_SESSION['usuario'] = $empleadoData['Usuario'];
                    $_SESSION['rol'] = $empleadoData['Rol']; 
                    
                    header("Location: index.php?controller=Producto&action=index");
                    exit();
                }

                $error = "Usuario o contraseña incorrectos.";
                require_once "views/login/index.php";

            } catch (PDOException $e) {
                $error = "Error crítico de base de datos. Intente más tarde.";
                error_log("Error de Login: " . $e->getMessage());
                require_once "views/login/index.php";
            }
        } else {
            header("Location: index.php?controller=Login&action=index");
            exit();
        }
    }
    
    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        header("Location: index.php?controller=Login&action=index");
        exit();
    }
}
?>