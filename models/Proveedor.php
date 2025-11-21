<?php
require_once "config/database.php";

class Proveedor {
    private $conn;
    private $table_name = "Proveedores";

    public $Id_Proveedor;
    public $Nombre;
    public $e_mail;
    public $Telefono;
    public $Direccion;
    public $Id_Producto_Relacion;
    public $error_message = ""; 

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $query = "SELECT pr.Id_Proveedor, pr.Nombre, pr.e_mail, pr.Telefono, pr.Direccion,
                        pp.Precio_Compra, p.Nombre AS ProductoNombre
                FROM Proveedores pr
                LEFT JOIN Proveedor_Producto pp ON pr.Id_Proveedor = pp.Id_Proveedor
                LEFT JOIN Productos p ON pp.Id_Producto = p.Id_Producto
                ORDER BY pr.Nombre, p.Nombre";
                
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE Id_Proveedor = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
  
    public function getProductosAux() {
        $query = "SELECT Id_Producto, Nombre FROM Productos ORDER BY Nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

        public function create() {
        $query = "{CALL sp_InsertarProveedorYRelacion(?, ?, ?, ?, ?)}";
        $stmt = $this->conn->prepare($query);

        try {
            $stmt->bindParam(1, $this->Nombre);
            $stmt->bindParam(2, $this->e_mail);
            $stmt->bindParam(3, $this->Telefono);
            $stmt->bindParam(4, $this->Direccion);
            $stmt->bindParam(5, $this->Id_Producto_Relacion);

            return $stmt->execute();

        } catch (PDOException $e) {
            $this->error_message = $e->getMessage();
            error_log("Error al insertar proveedor (SP): " . $e->getMessage()); 
            return false;
        }
    }


    public function update() {
        $query = "UPDATE " . $this->table_name . "
                  SET Nombre = :nombre, e_mail = :email, Telefono = :telefono, Direccion = :direccion
                  WHERE Id_Proveedor = :id";
        $stmt = $this->conn->prepare($query);

        try {
            $stmt->bindParam(":nombre", $this->Nombre);
            $stmt->bindParam(":email", $this->e_mail);
            $stmt->bindParam(":telefono", $this->Telefono);
            $stmt->bindParam(":direccion", $this->Direccion);
            $stmt->bindParam(":id", $this->Id_Proveedor);
            return $stmt->execute();
        } catch (PDOException $e) {
            $this->error_message = $e->getMessage();
            return false;
        }
    }

    public function delete($id) {
        try {
            $this->conn->beginTransaction(); 

            $query_relacion = "DELETE FROM Proveedor_Producto WHERE Id_Proveedor = :id";
            $stmt_relacion = $this->conn->prepare($query_relacion);
            $stmt_relacion->bindParam(":id", $id);
            $stmt_relacion->execute();

            $query_proveedor = "DELETE FROM " . $this->table_name . " WHERE Id_Proveedor = :id";
            $stmt_proveedor = $this->conn->prepare($query_proveedor);
            $stmt_proveedor->bindParam(":id", $id);
            $stmt_proveedor->execute();

            $this->conn->commit();
            return true;
            
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            $this->error_message = "No se pudo eliminar el proveedor. Error: " . $e->getMessage();
            return false;
        }
    }
}
?>