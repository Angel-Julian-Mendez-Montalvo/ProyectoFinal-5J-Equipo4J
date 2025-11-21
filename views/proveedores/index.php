<main class="main-content-form">
    <div class="search-container">
        <h2>Listado de Proveedores</h2>
        <a href="index.php?controller=Proveedor&action=create" class="cta-button" style="margin-bottom: 20px; display: inline-block;">
            + Nuevo Proveedor
        </a>
        <div class="results-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
                        <th>Producto Principal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $filas_encontradas = false;
                    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        $filas_encontradas = true;
                        echo "<tr>";
                        echo "<td>" . $row['Id_Proveedor'] . "</td>";
                        echo "<td>" . htmlspecialchars($row['Nombre']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['e_mail']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Telefono']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Direccion']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['ProductoNombre']) . "</td>";
                        echo "<td>";
                        echo "<a href='index.php?controller=Proveedor&action=edit&id=" . $row['Id_Proveedor'] . "'>Editar</a>";
                        echo " | ";
                        echo "<a href='index.php?controller=Proveedor&action=delete&id=" . $row['Id_Proveedor'] . "' onclick='return confirm(\"¿Estás seguro?\")'>Eliminar</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    if (!$filas_encontradas) {
                        echo "<tr><td colspan='7' style='text-align:center;'>No hay proveedores registrados.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</main>