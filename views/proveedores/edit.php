<main class="main-content-form">
    <div class="search-container" style="max-width: 600px;">
        <h2>Editar Proveedor</h2>
        <?php $data = $data ?? null; ?>
        <form action="index.php?controller=Proveedor&action=edit" method="POST">
            <input type="hidden" name="Id_Proveedor" value="<?php echo htmlspecialchars($data['Id_Proveedor'] ?? ''); ?>">

            <div class="form-group">
                <label for="Nombre">Nombre del Proveedor:</label>
                <input type="text" id="Nombre" name="Nombre" value="<?php echo htmlspecialchars($data['Nombre'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="e_mail">Email:</label>
                <input type="email" id="e_mail" name="e_mail" value="<?php echo htmlspecialchars($data['e_mail'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="Telefono">Teléfono:</label>
                <input type="tel" id="Telefono" name="Telefono" value="<?php echo htmlspecialchars($data['Telefono'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="Direccion">Dirección:</label>
                <input type="text" id="Direccion" name="Direccion" value="<?php echo htmlspecialchars($data['Direccion'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="Id_Producto">Producto Principal que Provee:</label>
                <select id="Id_Producto" name="Id_Producto" required>
                    <option value="">-- Seleccione un Producto --</option>
                    <?php foreach ($productos as $producto): ?>
                        <option value="<?php echo $producto['Id_Producto']; ?>" 
                                <?php echo ($producto['Id_Producto'] == ($data['Id_Producto'] ?? '')) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($producto['Nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="cta-button" style="padding: 10px 25px;">Actualizar Proveedor</button>
            <a href="index.php?controller=Proveedor&action=index" class="cta-button" style="background-color: #6c757d; padding: 10px 25px;">Cancelar</a>
        </form>
    </div>
</main>
<style> .form-group select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 5px; } .form-group{margin-bottom:15px;text-align:left}.form-group label{display:block;margin-bottom:5px;font-weight:700}.form-group input,.form-group textarea{width:100%;padding:8px;box-sizing:border-box;border:1px solid #ccc;border-radius:5px} 
    
</style>