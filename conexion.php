<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "yoga";

$conn = new mysqli($servername, $username, $password, $database);

// Verificar conexión
if ($conn->connect_error) {
    die("
    <html>
        <head>
            <style>
                body {
                    background: linear-gradient(to right, #ffe9f2, #e8f8ff);
                    font-family: 'Segoe UI', sans-serif;
                    text-align: center;
                    padding-top: 100px;
                }
                .error-box {
                    background: white;
                    padding: 30px;
                    width: 50%;
                    margin: auto;
                    border-radius: 20px;
                    box-shadow: 0px 4px 20px rgba(0,0,0,0.1);
                    color: #d9534f;
                }
            </style>
        </head>
        <body>
            <div class='error-box'>
                <h2>Error de Conexión ❌</h2>
                <p>No se pudo conectar a la base de datos.</p>
                <p>" . $conn->connect_error . "</p>
            </div>
        </body>
    </html>
    ");
}
?>
