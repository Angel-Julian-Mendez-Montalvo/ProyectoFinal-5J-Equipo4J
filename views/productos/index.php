<main class="main-content-form">
    <div class="search-container">
        <h2>Listado de Productos (Inventario)</h2>

        <a href="index.php?controller=Producto&action=create" class="cta-button" style="margin-bottom: 20px; display: inline-block;">
            + Nuevo Producto
        </a>

        <div class="results-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $filas_encontradas = false; 

                    while ($row = $result->fetch(PDO::FETCH_ASSOC)) { 
                                        
                        $filas_encontradas = true;

                        echo "<tr>";
                        echo "<td>" . $row['Id_Producto'] . "</td>";
                        echo "<td>" . htmlspecialchars($row['Nombre']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Descripcion']) . "</td>"; 
                        echo "<td>$" . number_format($row['Precio'], 2) . "</td>";
                        echo "<td>" . $row['Stock'] . "</td>"; 
                        echo "<td>";
                        echo "<a href='index.php?controller=Producto&action=edit&id=" . $row['Id_Producto'] . "'>Editar</a>";
                        echo " | ";
                        echo "<a href='index.php?controller=Producto&action=delete&id=" . $row['Id_Producto'] . "' onclick='return confirm(\"¿Estás seguro de eliminar este producto?\")'>Eliminar</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    
                    if (!$filas_encontradas) {
                        echo "<tr><td colspan='6' style='text-align:center;'>No hay productos registrados.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<style>
    background-image: url('/mvcsqlserver/views/img/fondo_farmacia.jpg');
</style>