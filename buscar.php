<?php
include "conexion.php";

$busqueda = $_GET['busqueda'];

$sql = "SELECT * FROM contactos 
        WHERE nombre LIKE '%$busqueda%' 
        OR email LIKE '%$busqueda%'";

$result = $conn->query($sql);

echo "<h2>Resultados de la búsqueda</h2>";

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='8'>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Mensaje</th>
                <th>Creado</th>
            </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["id"]."</td>
                <td>".$row["nombre"]."</td>
                <td>".$row["email"]."</td>
                <td>".$row["telefono"]."</td>
                <td>".$row["mensaje"]."</td>
                <td>".$row["creado_en"]."</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "No se encontraron resultados.";
}

$conn->close();
?>
