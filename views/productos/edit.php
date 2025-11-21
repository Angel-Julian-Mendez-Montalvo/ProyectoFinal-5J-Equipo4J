<main class="main-content-form">
    <div class="search-container" style="max-width: 600px;">
        <h2>Editar Producto del Inventario</h2>

        <form action="index.php?controller=Producto&action=edit" method="POST">
            
            <input type="hidden" name="Id_Producto" value="<?php echo $producto->Id_Producto; ?>">

            <div class="form-group">
                <label for="Nombre">Nombre del Producto:</label>
                <input type="text" id="Nombre" name="Nombre" value="<?php echo htmlspecialchars($producto->Nombre); ?>" required>
            </div>

            <div class="form-group">
                <label for="Descripcion">Descripción:</label>
                 <textarea id="Descripcion" name="Descripcion" rows="3"><?php echo htmlspecialchars($producto->Descripcion); ?></textarea>
            </div>

            <div class="form-group-row">
                <div class="form-group">
                    <label for="Precio">Precio:</label>
                     <input type="number" id="Precio" name="Precio" step="0.01" value="<?php echo $producto->Precio; ?>" required>
                </div>
                <div class="form-group">
                    <label for="Stock">Stock (Inventario):</label>
                     <input type="number" id="Stock" name="Stock" value="<?php echo $producto->Stock; ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="Codigo_Postal">Código Postal (Almacén):</label>
                 <input type="text" id="Codigo_Postal" name="Codigo_Postal" value="<?php echo htmlspecialchars($producto->Codigo_Postal); ?>" required>
            </div>
            
            <button type="submit" class="cta-button" style="padding: 10px 25px;">Actualizar Producto</button>
            <a href="index.php?controller=Producto&action=index" class="cta-button" style="background-color: #6c757d; padding: 10px 25px;">Cancelar</a>

        </form>
    </div>
</main>

<style>
    .form-group { margin-bottom: 15px; text-align: left; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
    .form-group input, .form-group textarea { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px; }
    .form-group-row { display: flex; gap: 20px; }
    .form-group-row .form-group { width: 100%; }
    textarea { resize: vertical; }
</style>
