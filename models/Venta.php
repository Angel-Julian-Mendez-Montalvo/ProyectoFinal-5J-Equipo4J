<?php
require_once "config/database.php";

class Venta {
    private $conn;
    private $table_name = "Ventas";

    public $Id_Ventas;
    public $Id_Clientes;
    public $Id_Empleado;
    public $Fecha;
    public $Total;
    public $detalle_venta; 

    public $error_message = "";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }


    public function registrarVentaCompleta($metodo_pago) { 
        if (empty($this->detalle_venta)) {
            $this->error_message = "Debe agregar al menos un producto al detalle de venta.";
            return false;
        }

        $total_venta = 0;
        foreach ($this->detalle_venta as $item) {
            $total_venta += $item['cantidad'] * $item['precio'];
        }
        $this->Total = $total_venta;

        $nuevo_id_venta = 0;

        try {
            $query_sp_cabecera = "{CALL sp_RegistrarVentaCompleta(?, ?, ?, ?, ?, ?)}"; 
            $stmt_sp_cabecera = $this->conn->prepare($query_sp_cabecera);

            $stmt_sp_cabecera->bindParam(1, $this->Id_Clientes, PDO::PARAM_INT);
            $stmt_sp_cabecera->bindParam(2, $this->Id_Empleado, PDO::PARAM_INT);
            
            $stmt_sp_cabecera->bindParam(3, $metodo_pago);
            $stmt_sp_cabecera->bindParam(4, $this->Total); 
            $stmt_sp_cabecera->bindParam(5, $this->Total); 
            
            $stmt_sp_cabecera->bindParam(6, $nuevo_id_venta, PDO::PARAM_INT | PDO::PARAM_INPUT_OUTPUT, 4); 

            $stmt_sp_cabecera->execute();

            $this->conn->beginTransaction(); 
            
            $query_detalle = "INSERT INTO Detalle_Ventas (Id_Ventas, Id_Producto, Cantidad, Precio_Unitario) 
                              VALUES (?, ?, ?, ?)";
            $stmt_detalle = $this->conn->prepare($query_detalle);

            foreach ($this->detalle_venta as $item) {
                $stmt_detalle->bindParam(1, $nuevo_id_venta, PDO::PARAM_INT); 
                $stmt_detalle->bindParam(2, $item['id_producto'], PDO::PARAM_INT);
                $stmt_detalle->bindParam(3, $item['cantidad'], PDO::PARAM_INT);
                $stmt_detalle->bindParam(4, $item['precio']);
                $stmt_detalle->execute();
            }
            
            $this->conn->commit(); 

            $this->Id_Ventas = $nuevo_id_venta;
            return true;

        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                 $this->conn->rollBack();
            }
            
            $this->error_message = $e->getMessage();
            
            error_log("Fallo en transacción de Venta: " . $e->getMessage()); 
            
            return false;
        }
    }

    public function getHistorialVentas() {
        $query = "SELECT 
                    v.Id_Ventas, v.Fecha, v.Total,
                    c.Nombre AS NombreCliente, 
                    e.Nombre AS NombreEmpleado
                  FROM Ventas v
                  JOIN Clientes c ON v.Id_Clientes = c.Id_Clientes
                  JOIN Empleados e ON v.Id_Empleado = e.Id_Empleado
                  ORDER BY v.Fecha DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    
    public function getDatosAuxiliares() {
        $data = [];
        
        $queryClientes = "SELECT Id_Clientes, Nombre FROM Clientes ORDER BY Nombre";
        $stmtClientes = $this->conn->prepare($queryClientes);
        $stmtClientes->execute();
        $data['clientes'] = $stmtClientes->fetchAll(PDO::FETCH_ASSOC);

        $queryProductos = "SELECT Id_Producto, Nombre, Precio, Stock FROM Productos WHERE Stock > 0 ORDER BY Nombre";
        $stmtProductos = $this->conn->prepare($queryProductos);
        $stmtProductos->execute();
        $data['productos'] = $stmtProductos->fetchAll(PDO::FETCH_ASSOC);

        return $data;
    }
}
?>