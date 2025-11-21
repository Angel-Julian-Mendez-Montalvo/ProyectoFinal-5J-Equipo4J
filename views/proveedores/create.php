<main class="main-content-form">
    <div class="search-container" style="max-width: 600px;">
        <h2>Registrar Nuevo Proveedor</h2>

        <?php
        $error_msg = isset($_GET['error']) ? htmlspecialchars(urldecode($_GET['error'])) : null;
        if ($error_msg): ?>
            <div class="error-message" style="margin-bottom: 20px;">
                <strong>Error de Integridad:</strong> <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <form action="index.php?controller=Proveedor&action=store" method="POST">
            
            <div class="form-group">
                <label for="Nombre">Nombre del Proveedor:</label>
                <input type="text" id="Nombre" name="Nombre" required>
            </div>
            <div class="form-group">
                <label for="e_mail">Email:</label>
                <input type="email" id="e_mail" name="e_mail" required>
            </div>
            <div class="form-group">
                <label for="Telefono">Teléfono:</label>
                <input type="tel" 
                        id="Telefono" 
                        name="Telefono" 
                        required
                        pattern="[0-9]{10}" 
                        maxlength="10"
                        title="El número de teléfono debe tener exactamente 10 dígitos (solo números)."
                        onkeypress="return event.charCode >= 48 && event.charCode <= 57">
            </div>
            <div class="form-group">
                <label for="Direccion">Dirección:</label>
                <input type="text" id="Direccion" name="Direccion" required>
            </div>
            
            <hr style="margin: 20px 0;">
            
            <div class="form-group">
                <label for="Id_Producto">Producto Principal que Provee:</label>
                <select id="Id_Producto" name="Id_Producto" required>
                    <option value="">-- Seleccione un Producto --</option>
                    <?php 
                    foreach ($productos as $producto): 
                    ?>
                        <option value="<?php echo $producto['Id_Producto']; ?>">
                            <?php echo htmlspecialchars($producto['Nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div style="margin-top: 30px;">
                <button type="submit" class="cta-button" style="padding: 10px 25px;">Guardar Proveedor</button>
                <a href="index.php?controller=Proveedor&action=index" class="cta-button" style="background-color: #6c757d; padding: 10px 25px;">Cancelar</a>
            </div>
        </form>
    </div>
</main>
<style> .form-group select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 5px; } .form-group{margin-bottom:15px;text-align:left}.form-group label{display:block;margin-bottom:5px;font-weight:700}.form-group input,.form-group textarea{width:100%;padding:8px;box-sizing:border-box;border:1px solid #ccc;border-radius:5px} </style>