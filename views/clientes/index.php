<main class="main-content-form">
    <div class="search-container">
        <h2>Listado de Clientes</h2>
        <a href="index.php?controller=Cliente&action=create" class="cta-button" style="margin-bottom: 20px; display: inline-block;">
            + Nuevo Cliente
        </a>
        <div class="results-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $filas_encontradas = false;
                    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        $filas_encontradas = true;
                        echo "<tr>";
                        echo "<td>" . $row['Id_Clientes'] . "</td>";
                        echo "<td>" . htmlspecialchars($row['Nombre']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Direccion']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Telefono']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['e_mail']) . "</td>";
                        echo "<td>";
                        echo "<a href='index.php?controller=Cliente&action=edit&id=" . $row['Id_Clientes'] . "'>Editar</a>";
                        echo " | ";
                        echo "<a href='index.php?controller=Cliente&action=delete&id=" . $row['Id_Clientes'] . "' onclick='return confirm(\"¿Estás seguro?\")'>Eliminar</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    if (!$filas_encontradas) {
                        echo "<tr><td colspan='6' style='text-align:center;'>No hay clientes registrados.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</main>