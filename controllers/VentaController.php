<?php
require_once "models/Venta.php";

class VentaController {

    public function index() {
        $venta = new Venta();
        $result = $venta->getHistorialVentas();
        
        require_once "views/layout/header.php";
        require_once "views/ventas/index.php";
        require_once "views/layout/footer.php";
    }

    public function create() {
        $venta = new Venta();
        
        $data = $venta->getDatosAuxiliares();
        $clientes = $data['clientes'];
        $productos = $data['productos']; 

        require_once "views/layout/header.php";
        require_once "views/ventas/create.php";
        require_once "views/layout/footer.php";
    }

    public function store() {
        if ($_POST) {
            $venta = new Venta();
            $venta->Id_Clientes = $_POST['Id_Clientes'];
            $venta->Id_Empleado = 1;
            
            $metodo_pago = $_POST['Metodo_de_Pago']; 
            
            $detalle = [];
            if (isset($_POST['producto_id']) && is_array($_POST['producto_id'])) {
                $ids = $_POST['producto_id'];
                $cantidades = $_POST['cantidad'];
                $precios = $_POST['precio_unitario'];
                
                foreach ($ids as $key => $id_producto) {
                    if ($cantidades[$key] > 0) { 
                        $detalle[] = [
                            'id_producto' => $id_producto,
                            'cantidad' => $cantidades[$key],
                            'precio' => $precios[$key]
                        ];
                    }
                }
            }

            $venta->detalle_venta = $detalle;

            if ($venta->registrarVentaCompleta($metodo_pago)) { 
                header("Location: index.php?controller=Venta&action=index&msg=success");
                exit();
            } else {

                $error_db = $venta->error_message;
                header("Location: index.php?controller=Venta&action=create&error_msg=" . urlencode($error_db));
                exit();
            }
        }
        
        header("Location: index.php?controller=Venta&action=create");
        exit();
    }
}
?>