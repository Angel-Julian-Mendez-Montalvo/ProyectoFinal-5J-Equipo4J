<main class="main-content-form">
    <div class="search-container" style="max-width: 600px;">
        <h2>Agregar Nuevo Cliente</h2>
        <form action="index.php?controller=Cliente&action=create" method="POST">
            <div class="form-group">
                <label for="Nombre">Nombre:</label>
                <input type="text" id="Nombre" name="Nombre" required>
            </div>
            <div class="form-group">
                <label for="Direccion">Dirección:</label>
                <input type="text" id="Direccion" name="Direccion" required>
            </div>
            <div class="form-group-row">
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
                    <label for="Codigo_Postal">Código Postal:</label>
                    <input type="text" id="Codigo_Postal" name="Codigo_Postal" required>
                </div>
            </div>
            <div class="form-group">
                <label for="e_mail">Email:</label>
                <input type="email" id="e_mail" name="e_mail" required>
            </div>
            <button type="submit" class="cta-button" style="padding: 10px 25px;">Guardar Cliente</button>
            <a href="index.php?controller=Cliente&action=index" class="cta-button" style="background-color: #6c757d; padding: 10px 25px;">Cancelar</a>
        </form>
    </div>
</main>
<style> 
    .form-group{margin-bottom:15px;text-align:left}
    .form-group label{display:block;margin-bottom:5px;font-weight:700}
    .form-group input,.form-group textarea{width:100%;padding:8px;box-sizing:border-box;border:1px solid #ccc;border-radius:5px}
    .form-group-row{display:flex;gap:20px}
    .form-group-row .form-group{flex:1}
    textarea{resize:vertical} 
</style>