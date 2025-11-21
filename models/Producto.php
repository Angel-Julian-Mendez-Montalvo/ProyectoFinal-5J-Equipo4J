<?php
require_once "config/database.php";

class Producto {
    private $conn;
    private $table_name = "Productos"; 


    public $Id_Producto;
    public $Nombre;
    public $Precio;
    public $Codigo_Postal;
    public $Descripcion;
    public $Stock;
    public $Id_Empleado;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }


    public function getAll() {
        $query = "SELECT Id_Producto, Nombre, Precio, Descripcion, Stock 
                     FROM " . $this->table_name . "
                     ORDER BY Nombre";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }


    public function getCodigosPostales() {
        $query = "SELECT DISTINCT Codigo_Postal FROM Empleados ORDER BY Codigo_Postal";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE Id_Producto = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row) {
            $this->Id_Producto = $row['Id_Producto'];
            $this->Nombre = $row['Nombre'];
            $this->Precio = $row['Precio'];
            $this->Codigo_Postal = $row['Codigo_Postal'];
            $this->Descripcion = $row['Descripcion'];
            $this->Stock = $row['Stock'];
            $this->Id_Empleado = $row['Id_Empleado'];
        }
    }


    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                    (Nombre, Precio, Codigo_Postal, Descripcion, Stock, Id_Empleado) 
                  VALUES 
                    (:nombre, :precio, :codigo_postal, :descripcion, :stock, :id_empleado)";
        
        $stmt = $this->conn->prepare($query);

        $this->Nombre = htmlspecialchars(strip_tags($this->Nombre));
        $this->Precio = htmlspecialchars(strip_tags($this->Precio));
        $this->Codigo_Postal = htmlspecialchars(strip_tags($this->Codigo_Postal));
        $this->Descripcion = htmlspecialchars(strip_tags($this->Descripcion));
        $this->Stock = htmlspecialchars(strip_tags($this->Stock));
        $this->Id_Empleado = htmlspecialchars(strip_tags($this->Id_Empleado));


        $stmt->bindParam(":nombre", $this->Nombre);
        $stmt->bindParam(":precio", $this->Precio);
        $stmt->bindParam(":codigo_postal", $this->Codigo_Postal);
        $stmt->bindParam(":descripcion", $this->Descripcion);
        $stmt->bindParam(":stock", $this->Stock);
        $stmt->bindParam(":id_empleado", $this->Id_Empleado);
        
        return $stmt->execute();
    }


    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                    SET 
                        Nombre = :nombre, 
                        Precio = :precio, 
                        Codigo_Postal = :codigo_postal,
                        Descripcion = :descripcion,
                        Stock = :stock,
                        Id_Empleado = :id_empleado
                    WHERE 
                        Id_Producto = :id";
        
        $stmt = $this->conn->prepare($query);

        $this->Nombre = htmlspecialchars(strip_tags($this->Nombre));
        $this->Precio = htmlspecialchars(strip_tags($this->Precio));
        $this->Codigo_Postal = htmlspecialchars(strip_tags($this->Codigo_Postal));
        $this->Descripcion = htmlspecialchars(strip_tags($this->Descripcion));
        $this->Stock = htmlspecialchars(strip_tags($this->Stock));
        $this->Id_Empleado = htmlspecialchars(strip_tags($this->Id_Empleado));
        $this->Id_Producto = htmlspecialchars(strip_tags($this->Id_Producto));


        $stmt->bindParam(":nombre", $this->Nombre);
        $stmt->bindParam(":precio", $this->Precio);
        $stmt->bindParam(":codigo_postal", $this->Codigo_Postal);
        $stmt->bindParam(":descripcion", $this->Descripcion);
        $stmt->bindParam(":stock", $this->Stock);
        $stmt->bindParam(":id_empleado", $this->Id_Empleado);
        $stmt->bindParam(":id", $this->Id_Producto); 
        
        return $stmt->execute();
    }


    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE Id_Producto = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        
        return $stmt->execute();
    }
}
?>