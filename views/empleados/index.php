<main class="main-content-form">
    <div class="search-container">
        <h2>Listado de Empleados</h2>
        <div class="results-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Puesto</th>
                        <th>Salario</th>
                        <th>Teléfono</th>
                        <th>Código Postal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $filas_encontradas = false;
                    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        $filas_encontradas = true;
                        echo "<tr>";
                        echo "<td>" . $row['Id_Empleado'] . "</td>";
                        echo "<td>" . htmlspecialchars($row['Nombre']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Puesto']) . "</td>";
                        echo "<td>$" . number_format($row['Salario'], 2) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Telefono']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Codigo_Postal']) . "</td>";
                        echo "</tr>";
                    }
                    if (!$filas_encontradas) {
                        echo "<tr><td colspan='6' style='text-align:center;'>No hay empleados registrados.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</main>