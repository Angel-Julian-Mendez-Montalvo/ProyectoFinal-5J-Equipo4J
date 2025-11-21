<?php
class Database {

    private $host = "localhost\\SQLEXPRESS";
    
    private $db_name = "Farmacia";
    private $username = "web_mmaj";  
    private $password = "mrangel1987";
    
    public $conn;

    public function getConnection(){
        $this->conn = null;
        try{
            $dsn = "sqlsrv:Server={$this->host};Database={$this->db_name}";

            $this->conn = new PDO($dsn, $this->username, $this->password);

            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
        }catch(PDOException $exception){
            echo "<h1>ERROR DE CONEXIÓN CRÍTICO: NO SE PUDO CONECTAR AL SERVIDOR</h1>";
            
            $error_info = $exception->errorInfo ?? [];

            echo "Asegure que las credenciales y el driver 'sqlsrv' estén instalados y configurados.";
            echo "<br>Mensaje del error: " . $exception->getMessage();
            echo "<p><strong>CÓDIGO SQL SERVER (SQLSTATE):</strong> " . ($error_info[0] ?? 'N/A') . "</p>";
            echo "<p><strong>MENSAJE TÉCNICO DE PDO:</strong> " . $exception->getMessage() . "</p>";
            die();
        }
        return $this->conn;
    }
}
?>