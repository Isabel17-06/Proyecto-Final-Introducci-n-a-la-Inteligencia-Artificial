<?php
// guardar_contacto.php
$servername = "localhost";
$username = "root";
$password = "";
$database = "yoga";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $database);

// Verificar conexión
if ($conn->connect_error) {
    die('<div style="padding:40px; text-align:center; background:#fee; border-radius:10px;">
            <h2 style="color:#c00;">Error de conexión</h2>
            <p>' . $conn->connect_error . '</p>
            <a href="contacto.html" style="background:#d45b88; color:white; padding:10px 20px; border-radius:5px;">
                Volver
            </a>
         </div>');
}

// Recibir datos
$nombre = $conn->real_escape_string($_POST['nombre'] ?? '');
$email = $conn->real_escape_string($_POST['email'] ?? '');
$telegram = $conn->real_escape_string($_POST['telegram'] ?? '');
$mensaje = $conn->real_escape_string($_POST['mensaje'] ?? '');

// Validar
if (empty($nombre) || empty($email) || empty($mensaje)) {
    mostrarError("Por favor completa todos los campos requeridos (*)");
    exit;
}

// Insertar en BD
$sql = "INSERT INTO contactos (nombre, email, telegram_id, mensaje, creado_en) 
        VALUES ('$nombre', '$email', " . ($telegram ? "'$telegram'" : "NULL") . ", '$mensaje', NOW())";

if ($conn->query($sql) === TRUE) {
    // INTEGRACIÓN CON N8N - ENVIAR A TELEGRAM
    if (!empty($telegram)) {
        $webhook_data = [
            'action' => 'contact_message',
            'telegram_user' => $telegram,
            'nombre' => $nombre,
            'email' => $email,
            'mensaje' => $mensaje,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        $options = [
            'http' => [
                'method' => 'POST',
                'header' => 'Content-Type: application/json',
                'content' => json_encode($webhook_data),
                'timeout' => 2
            ]
        ];
        
        $context = stream_context_create($options);
        @file_get_contents('http://localhost:5678/webhook-telegram', false, $context);
    }
    
    mostrarExito($nombre, $email, $telegram);
} else {
    mostrarError("Error al guardar: " . $conn->error);
}

$conn->close();

// FUNCIONES
function mostrarExito($nombre, $email, $telegram) {
    echo '<!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Mensaje Enviado</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body { background: #fdf5f8; padding: 20px; }
            .success-box { 
                max-width: 600px; 
                margin: 50px auto; 
                background: white; 
                padding: 40px; 
                border-radius: 20px; 
                box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
                text-align: center; 
            }
        </style>
    </head>
    <body>
        <div class="success-box">
            <h2 style="color:#d45b88;">✅ Mensaje Enviado</h2>
            <p>Gracias ' . htmlspecialchars($nombre) . ', hemos recibido tu mensaje.</p>';
    
    if (!empty($telegram)) {
        echo '<div class="alert alert-info mt-3">
                <i class="fab fa-telegram"></i> 
                Mensaje enviado a Telegram: @' . htmlspecialchars($telegram) . '
              </div>';
    }
    
    echo '<a href="contacto.html" class="btn mt-3" style="background:#d45b88; color:white;">
            Volver a Contacto
          </a>
        </div>
    </body>
    </html>';
}

function mostrarError($mensaje) {
    echo '<div style="padding:40px; text-align:center;">
            <h2 style="color:#c00;">Error</h2>
            <p>' . htmlspecialchars($mensaje) . '</p>
            <a href="contacto.html" style="background:#d45b88; color:white; padding:10px 20px; border-radius:5px;">
                Volver
            </a>
          </div>';
}
?>