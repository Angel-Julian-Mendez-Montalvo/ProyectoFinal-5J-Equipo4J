<main class="main-content-form">
    <div class="search-container" style="max-width: 600px;">
        <h2>Editar Cliente</h2>
        <form action="index.php?controller=Cliente&action=edit" method="POST">
            <input type="hidden" name="Id_Clientes" value="<?php echo $cliente->Id_Clientes; ?>">
            <div class="form-group">
                <label for="Nombre">Nombre:</label>
                <input type="text" id="Nombre" name="Nombre" value="<?php echo htmlspecialchars($cliente->Nombre); ?>" required>
            </div>
            <div class="form-group">
                <label for="Direccion">Dirección:</label>
                <input type="text" id="Direccion" name="Direccion" value="<?php echo htmlspecialchars($cliente->Direccion); ?>" required>
            </div>
             <div class="form-group-row">
                <div class="form-group">
                    <label for="Telefono">Teléfono:</label>
                    <input type="tel" id="Telefono" name="Telefono" value="<?php echo htmlspecialchars($cliente->Telefono); ?>" required>
                </div>
                 <div class="form-group">
                    <label for="Codigo_Postal">Código Postal:</label>
                    <input type="text" id="Codigo_Postal" name="Codigo_Postal" value="<?php echo htmlspecialchars($cliente->Codigo_Postal); ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label for="e_mail">Email:</label>
                <input type="email" id="e_mail" name="e_mail" value="<?php echo htmlspecialchars($cliente->e_mail); ?>" required>
            </div>
            <button type="submit" class="cta-button" style="padding: 10px 25px;">Actualizar Cliente</button>
            <a href="index.php?controller=Cliente&action=index" class="cta-button" style="background-color: #6c757d; padding: 10px 25px;">Cancelar</a>
        </form>
    </div>
</main>
<style> .form-group{margin-bottom:15px;text-align:left}.form-group label{display:block;margin-bottom:5px;font-weight:700}.form-group input,.form-group textarea{width:100%;padding:8px;box-sizing:border-box;border:1px solid #ccc;border-radius:5px}.form-group-row{display:flex;gap:20px}.form-group-row .form-group{flex:1}textarea{resize:vertical} </style>