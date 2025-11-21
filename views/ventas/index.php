<main class="main-content-form">
    <div class="search-container">
        <h2>Historial de Ventas</h2>
        
        <a href="index.php?controller=Venta&action=create" class="cta-button" style="margin-bottom: 20px; display: inline-block;">
            + Nueva Venta
        </a>

        <div class="results-table">
            <table>
                <thead>
                    <tr>
                        <th>ID Venta</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Empleado</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $filas_encontradas = false;
                    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        $filas_encontradas = true;
                        echo "<tr>";
                        echo "<td>" . $row['Id_Ventas'] . "</td>";
                        echo "<td>" . (new DateTime($row['Fecha']))->format('d/m/Y') . "</td>";
                        echo "<td>" . htmlspecialchars($row['NombreCliente']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['NombreEmpleado']) . "</td>";
                        echo "<td>$" . number_format($row['Total'], 2) . "</td>";
                        echo "</tr>";
                    }
                    if (!$filas_encontradas) {
                        echo "<tr><td colspan='5' style='text-align:center;'>No hay ventas registradas.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</main>