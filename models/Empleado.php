<?php
require_once "config/database.php";

class Empleado {
    private $conn;
    private $table_name = "Empleados";

    public $Id_Empleado;
    public $Nombre;
    public $Puesto;
    public $Salario;
    public $Telefono;
    public $Codigo_Postal;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $query = "SELECT Id_Empleado, Nombre, Puesto, Salario, Telefono FROM " . $this->table_name . " ORDER BY Nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function verificarLogin(string $usuario): ?array {

        $query = "{CALL sp_VerificarLogin(?)}"; 
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $usuario); 
            $stmt->execute();

            if ($stmt->rowCount() === 1) {
                $userData = $stmt->fetch(PDO::FETCH_ASSOC);
                
                
                $userData['Contrasena'] = trim($userData['Contrasena']); 
                
                return $userData; 
            }
            return null;
        } catch (PDOException $e) {
            error_log("Error de BD en verificarLogin: " . $e->getMessage());
            throw new Exception("Fallo en la consulta de login."); 
        }
    }


    public function create($nombre, $puesto, $salario, $tel, $cp, $user, $hash_pass, $rol) {
        $nuevo_id = 0;
        
  
        $query = "{CALL sp_InsertarEmpleado(?, ?, ?, ?, ?, ?, ?, ?, ?)}"; 
        
        try {
            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(1, $nombre);
            $stmt->bindParam(2, $puesto);
            $stmt->bindParam(3, $salario);
            $stmt->bindParam(4, $tel);
            $stmt->bindParam(5, $cp);
            $stmt->bindParam(6, $user);
            $stmt->bindParam(7, $hash_pass);
            $stmt->bindParam(8, $rol);
            

            $stmt->bindParam(9, $nuevo_id, PDO::PARAM_INT | PDO::PARAM_INPUT_OUTPUT, 4); 

            $stmt->execute();
            
            return $nuevo_id; 

        } catch (PDOException $e) {

            error_log("Error al crear empleado (SP): " . $e->getMessage());
            return false;
        }
    }
}
?>