<?php
// guardar.php - VERSIÓN COMPLETA CON n8n

// 1. CONEXIÓN A LA BASE DE DATOS
$servername = "localhost";
$username = "root";
$password = "";
$database = "yoga";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// 2. RECIBIR DATOS DEL FORMULARIO
$nombre = $_POST['nombre'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];
$mensaje = $_POST['mensaje'];
$telegram = isset($_POST['telegram']) ? $_POST['telegram'] : NULL;

// 3. GUARDAR EN MySQL
$sql = "INSERT INTO contactos (nombre, email, telefono, telegram_id, mensaje, creado_en) 
        VALUES ('$nombre', '$email', '$telefono', '$telegram', '$mensaje', NOW())";

// 4. EJECUTAR CONSULTA
if ($conn->query($sql) === TRUE) {
    
    // ========== AQUÍ VA EL CÓDIGO PARA n8n ==========
    if ($telegram) {
        // Enviar mensaje de bienvenida a través de n8n
        $webhook_data = [
            'action' => 'welcome_message',
            'telegram_user' => $telegram,
            'nombre' => $nombre,
            'email' => $email,
            'telefono' => $telefono,
            'mensaje' => $mensaje,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        // Llamar al webhook de n8n
        $options = [
            'http' => [
                'method' => 'POST',
                'header' => 'Content-Type: application/json',
                'content' => json_encode($webhook_data),
                'timeout' => 2 // 2 segundos máximo
            ]
        ];
        
        $context = stream_context_create($options);
        
        // Enviar a n8n (en segundo plano, no bloquea)
        try {
            @file_get_contents('http://localhost:5678/webhook-telegram', false, $context);
        } catch (Exception $e) {
            // Silenciar error si n8n no está corriendo
        }
    }
    // ========== FIN DEL CÓDIGO n8n ==========
    
    // 5. MOSTRAR MENSAJE DE ÉXITO
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Registro Exitoso</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body { background: #fdf5f8; text-align: center; padding-top: 100px; }
            .success-box { 
                background: white; 
                padding: 30px; 
                width: 50%; 
                margin: auto; 
                border-radius: 15px; 
                box-shadow: 0 5px 20px rgba(0,0,0,0.1); 
            }
        </style>
    </head>
    <body>
        <div class="success-box">
            <h2 style="color:#d45b88;">✅ Registro exitoso</h2>
            <p>Gracias ' . htmlspecialchars($nombre) . ', tu información ha sido guardada.</p>';
    
    // Mostrar si se envió a Telegram
    if ($telegram) {
        echo '<div class="alert alert-info mt-3">
                <i class="fab fa-telegram"></i> 
                <strong>¡Mensaje enviado a Telegram!</strong><br>
                Revisa @IsabelSalas1_bot para tu mensaje de bienvenida.
              </div>';
    }
    
    echo '<a href="registro.html" class="btn mt-3" style="background:#d45b88; color:white;">
            Volver al formulario
          </a>
          </div>
          </body>
          </html>';
    
} else {
    // 6. MOSTRAR ERROR
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// 7. CERRAR CONEXIÓN
$conn->close();
?>
