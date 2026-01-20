<?php
include "conexion.php";

$nombre = $_GET['nombre'];

$sql = "SELECT * FROM contactos WHERE nombre LIKE '%$nombre%'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de Búsqueda</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --rosa: #f7c6d9;
            --celeste: #c7e9f7;
            --morado: #d8c8ff;
        }

        body {
            background: linear-gradient(to right, #ffe9f2, #e8f8ff);
            font-family: "Segoe UI", sans-serif;
        }

        .card {
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0px 4px 20px rgba(0,0,0,0.1);
            background: white;
            margin-top: 40px;
        }

        th {
            background-color: var(--morado);
            color: white;
        }

        .btn-volver {
            background-color: var(--rosa);
            color: #fff;
            font-weight: bold;
            border-radius: 10px;
        }
        .btn-volver:hover {
            background-color: #e9a7c4;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center mt-4 fw-bold" style="color:#c46aa3;">Resultados de la Búsqueda</h2>

    <div class="card mt-4">

        <?php if ($result->num_rows > 0) { ?>
            
            <table class="table table-bordered table-striped mt-3">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Mensaje</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['nombre'] ?></td>
                            <td><?= $row['email'] ?></td>
                            <td><?= $row['telefono'] ?></td>
                            <td><?= $row['mensaje'] ?></td>
                            <td><?= $row['creado_en'] ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

        <?php } else { ?>

            <h3 class="text-center text-danger">❌ No se encontraron resultados</h3>
            <p class="text-center">Intenta buscar con otro nombre.</p>

        <?php } ?>

        <a href="buscar.html" class="btn btn-volver w-100 mt-4">Volver</a>
    </div>
</div>

</body>
</html>
