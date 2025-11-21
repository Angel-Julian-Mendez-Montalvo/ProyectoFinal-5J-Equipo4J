<main class="main-content-form">
    <div class="search-container">
        <h2>Inventario Actual</h2>

        <div class="results-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Stock</th> 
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
                        echo "<td>" . $row['Stock'] . "</td>"; 
                        echo "</tr>";
                    }
                    
                    if (!$filas_encontradas) {
                        
                        echo "<tr><td colspan='4' style='text-align:center;'>No hay productos en el inventario.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</main>