<?php
require_once "config/database.php";

class Cliente {
    private $conn;
    private $table_name = "Clientes";

    
    public $Id_Clientes;
    public $Nombre;
    public $Direccion;
    public $Codigo_Postal;
    public $Telefono;
    public $e_mail;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

   
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY Nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE Id_Clientes = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row) {
            $this->Id_Clientes = $row['Id_Clientes'];
            $this->Nombre = $row['Nombre'];
            $this->Direccion = $row['Direccion'];
            $this->Codigo_Postal = $row['Codigo_Postal'];
            $this->Telefono = $row['Telefono'];
            $this->e_mail = $row['e_mail'];
        }
    }

   
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (Nombre, Direccion, Codigo_Postal, Telefono, e_mail)
                  VALUES (:nombre, :direccion, :codigo_postal, :telefono, :email)";
        $stmt = $this->conn->prepare($query);

        $this->Nombre = htmlspecialchars(strip_tags($this->Nombre));
        $this->Direccion = htmlspecialchars(strip_tags($this->Direccion));
        $this->Codigo_Postal = htmlspecialchars(strip_tags($this->Codigo_Postal));
        $this->Telefono = htmlspecialchars(strip_tags($this->Telefono));
        $this->e_mail = htmlspecialchars(strip_tags($this->e_mail));

        $stmt->bindParam(":nombre", $this->Nombre);
        $stmt->bindParam(":direccion", $this->Direccion);
        $stmt->bindParam(":codigo_postal", $this->Codigo_Postal);
        $stmt->bindParam(":telefono", $this->Telefono);
        $stmt->bindParam(":email", $this->e_mail);

        return $stmt->execute();
    }


    public function update() {
        $query = "UPDATE " . $this->table_name . "
                  SET Nombre = :nombre, Direccion = :direccion, Codigo_Postal = :codigo_postal,
                      Telefono = :telefono, e_mail = :email
                  WHERE Id_Clientes = :id";
        $stmt = $this->conn->prepare($query);

      
        $this->Nombre = htmlspecialchars(strip_tags($this->Nombre));
        $this->Direccion = htmlspecialchars(strip_tags($this->Direccion));
        $this->Codigo_Postal = htmlspecialchars(strip_tags($this->Codigo_Postal));
        $this->Telefono = htmlspecialchars(strip_tags($this->Telefono));
        $this->e_mail = htmlspecialchars(strip_tags($this->e_mail));
        $this->Id_Clientes = htmlspecialchars(strip_tags($this->Id_Clientes));


        $stmt->bindParam(":nombre", $this->Nombre);
        $stmt->bindParam(":direccion", $this->Direccion);
        $stmt->bindParam(":codigo_postal", $this->Codigo_Postal);
        $stmt->bindParam(":telefono", $this->Telefono);
        $stmt->bindParam(":email", $this->e_mail);
        $stmt->bindParam(":id", $this->Id_Clientes);

        return $stmt->execute();
    }


    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE Id_Clientes = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
?>