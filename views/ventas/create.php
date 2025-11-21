<main class="main-content-form">
    <div class="search-container" style="max-width: 800px;">
        <h2>Registrar Nueva Venta</h2>

        <main class="main-content-form">
            <div class="search-container" style="max-width: 800px;">

                <?php

                $display_error = null;
                if (isset($_GET['error_msg'])) {

                    $display_error = htmlspecialchars(urldecode($_GET['error_msg']));
                }
                ?>

                <?php 

                if ($display_error): 
                ?>
                    <div class="error-message" style="margin-bottom: 20px;">
                        <strong>Error de Transacción:</strong> <?php echo $display_error; ?>
                        <p style="margin-top: 5px; font-size: 0.9em; margin-bottom: 0;">(La venta fue revertida en el servidor)</p>
                    </div>
                <?php endif; ?>

                <form action="index.php?controller=Venta&action=store" method="POST" id="ventaForm">
                    
                    <div class="form-group-row">

        <form action="index.php?controller=Venta&action=store" method="POST" id="ventaForm">
            
            <div class="form-group-row">
                <div class="form-group" style="width: 50%;">
                    <label for="Id_Clientes">Cliente:</label>
                    <select id="Id_Clientes" name="Id_Clientes" class="input-select" required>
                        <option value="">-- Seleccione un Cliente --</option>
                        <?php foreach ($clientes as $cliente): ?>
                            <option value="<?php echo $cliente['Id_Clientes']; ?>">
                                <?php echo htmlspecialchars($cliente['Nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="width: 50%;">
                    <label for="Metodo_de_Pago">Método de Pago:</label>
                    <select id="Metodo_de_Pago" name="Metodo_de_Pago" class="input-select" required>
                        <option value="">-- Seleccione el Método --</option>
                        <option value="Efectivo">Efectivo</option>
                        <option value="Tarjeta de Crédito">Tarjeta de Crédito</option>
                        <option value="Tarjeta de Débito">Tarjeta de Débito</option>
                        <option value="Transferencia">Transferencia</option>
                    </select>
                </div>
            </div>
            
            <hr style="margin: 30px 0;">
            
            <h3 style="margin-bottom: 15px;">Añadir Productos:</h3>
            <div id="item-selector" class="form-group-row" style="align-items: flex-end;">
                <div class="form-group" style="width: 45%;">
                    <label for="producto_seleccionado">Producto (Stock > 0):</label>
                    <select id="producto_seleccionado" class="input-select" required>
                        <option value="" data-precio="0.00" data-stock="0">-- Seleccione Producto --</option>
                        <?php foreach ($productos as $producto): ?>
                            <option value="<?php echo $producto['Id_Producto']; ?>" 
                                    data-precio="<?php echo $producto['Precio']; ?>" 
                                    data-stock="<?php echo $producto['Stock']; ?>">
                                <?php echo htmlspecialchars($producto['Nombre']); ?> 
                                (Stock: <?php echo $producto['Stock']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="width: 20%;">
                    <label for="precio_display">Precio U. (Ref.):</label>
                    <input type="text" id="precio_display" value="$0.00" disabled>
                </div>
                <div class="form-group" style="width: 15%;">
                    <label for="stock_display">Stock (Ref.):</label>
                    <input type="text" id="stock_display" value="0" disabled>
                </div>
                <div class="form-group" style="width: 15%;">
                    <label for="cantidad_vender">Cant. Venta:</label>
                    <input type="number" id="cantidad_vender" value="1" min="1" disabled>
                </div>
                <div style="width: 5%; display: flex;">
                    <button type="button" onclick="agregarProducto()" class="cta-button" style="padding: 8px 12px; font-size: 1em; width: 100%;">+</button>
                </div>
            </div>
            
            <h3 style="margin-top: 40px;">Items Agregados:</h3>
            <table class="results-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Cant.</th>
                        <th>Precio U.</th>
                        <th>Subtotal</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody id="detalle-body">
                    </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" style="text-align: right; font-weight: bold;">TOTAL:</td>
                        <td id="total-final" style="font-weight: bold; color: #007BFF;">$0.00</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>

            <div id="hidden-inputs-container" style="display:none;"></div>
            
            <button type="submit" class="cta-button" style="padding: 10px 25px; margin-top: 20px;">Registrar Venta</button>
            <a href="index.php?controller=Venta&action=index" class="cta-button" style="background-color: #6c757d; padding: 10px 25px; margin-top: 20px;">Cancelar</a>

        </form>
    </div>
</main>

<script>
    let productosSeleccionados = []; 

    
    document.getElementById('producto_seleccionado').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const precio = selectedOption.getAttribute('data-precio');
        const stock = selectedOption.getAttribute('data-stock');
        const cantidadInput = document.getElementById('cantidad_vender');
        
        document.getElementById('precio_display').value = '$' + (precio ? parseFloat(precio).toFixed(2) : '0.00');
        document.getElementById('stock_display').value = stock || 0;
        
        
        cantidadInput.max = stock;
        cantidadInput.disabled = !stock || stock <= 0;
        cantidadInput.value = (stock > 0) ? 1 : 0;
    });

    function agregarProducto() {
        const select = document.getElementById('producto_seleccionado');
        const id_producto = select.value;
        const nombre_producto = select.options[select.selectedIndex].text.split('(')[0].trim();
        const precio = parseFloat(document.getElementById('precio_display').value.replace('$', ''));
        let cantidad = parseInt(document.getElementById('cantidad_vender').value);
        const stock_disponible = parseInt(document.getElementById('stock_display').value);

        if (!id_producto || id_producto === "" || stock_disponible <= 0) {
            alert('Por favor, seleccione un producto con stock disponible.');
            return;
        }
        if (cantidad <= 0) {
            alert('La cantidad a vender debe ser mayor a cero.');
            return;
        }

        
        const indiceExistente = productosSeleccionados.findIndex(p => p.id_producto === id_producto);
        let cantidad_actual = (indiceExistente !== -1) ? productosSeleccionados[indiceExistente].cantidad : 0;
        let cantidad_total_despues_de_agregar = cantidad_actual + cantidad;

        
        if (cantidad_total_despues_de_agregar > stock_disponible) {
            alert(`No hay suficiente stock. El total solicitado (${cantidad_total_despues_de_agregar}) excede el disponible (${stock_disponible}).`);
            return;
        }

        
        if (indiceExistente !== -1) {
            productosSeleccionados[indiceExistente].cantidad = cantidad_total_despues_de_agregar;
        } else {
            productosSeleccionados.push({
                id_producto: id_producto,
                nombre: nombre_producto,
                cantidad: cantidad,
                precio: precio
            });
        }
        
        dibujarDetalle();
        calcularTotal();
        document.getElementById('cantidad_vender').value = 1; 
    }
    
    function eliminarProducto(id_producto) {
        productosSeleccionados = productosSeleccionados.filter(p => p.id_producto !== id_producto);
        dibujarDetalle();
        calcularTotal();
    }

    function dibujarDetalle() {
        const detalleBody = document.getElementById('detalle-body');
        const hiddenInputs = document.getElementById('hidden-inputs-container');
        detalleBody.innerHTML = '';
        hiddenInputs.innerHTML = ''; 
        
        productosSeleccionados.forEach(item => {
            const subtotal = item.cantidad * item.precio;
            
            
            detalleBody.innerHTML += `
                <tr>
                    <td>${item.id_producto}</td>
                    <td>${item.nombre}</td>
                    <td>${item.cantidad}</td>
                    <td>$${item.precio.toFixed(2)}</td>
                    <td>$${subtotal.toFixed(2)}</td>
                    <td><button type="button" onclick="eliminarProducto('${item.id_producto}')" style="color: red; border: none; background: transparent; cursor: pointer;">X</button></td>
                </tr>
            `;

         
            hiddenInputs.innerHTML += `
                <input type="hidden" name="producto_id[]" value="${item.id_producto}">
                <input type="hidden" name="cantidad[]" value="${item.cantidad}">
                <input type="hidden" name="precio_unitario[]" value="${item.precio}">
            `;
        });
    }

    function calcularTotal() {
        let total = productosSeleccionados.reduce((sum, item) => sum + (item.cantidad * item.precio), 0);
        document.getElementById('total-final').textContent = '$' + total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }
    
 
    document.addEventListener('DOMContentLoaded', () => {
       
        document.getElementById('producto_seleccionado').dispatchEvent(new Event('change'));
    });
</script>

<style> 
    .form-group select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 5px; } 
    .results-table tfoot td { border-top: 2px solid #000; }
    .input-select { height: 38px; }
</style>