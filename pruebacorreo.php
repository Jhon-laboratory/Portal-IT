<?php

$idfact=31;
$to = 'sseguras@ransa.net'; // Dirección de correo del destinatario
//$to = 'sseguras@ransa.net; jceflav@ransa.net'; // Dirección de correo del destinatario
$subject = 'Nueva Factura Registrada #'.$idfact; // Asunto del correo

// Variables dinámicas
$nombreDestinatario = 'Nombre de bbdd';
$contenidoPersonalizado = 'Esta es una notificación de que la Factura # '.$idfact.' ha sido registrada.<br>
Para acceder a ella, por favor, haz clic en el siguiente enlace:
 <a href="https://ransa-seguro.com/Portal-Facturacion/pages/global/index.php?opc=ver_factura&dato='.$idfact.'">>Clic aquí<</a>';
$fechaEnvio = date('d/m/Y');
///    http://192.168.100.192
//     https://ransa-seguro.com/Portal-Facturacion/
//<a href="https://ransa-seguro.com/Portal-Facturacion/pages/global/index.php?opc=ver_factura&dato='.$idfact.'">>Clic aquí<</a>';
//<a href="http://192.168.100.192/Portal-Facturacion/pages/global/index.php?opc=ver_factura&dato='.$idfact.'">>Clic aquí<</a>
// Plantilla HTML
$message = '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Correo Electrónico</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            background-color: #ffffff;
            border-radius: 5px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #333;
        }
        p {
            color: #555;
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #aaa;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Hola, ' . $nombreDestinatario . '!</h1>
        ' . $contenidoPersonalizado . '
        <p>Fecha de factura: ' . $fechaEnvio . '</p>
        <p>¡Gracias por tu atención!</p>
        <div class="footer">
            <p>Este es un correo automático, por favor no responder.</p>
        </div>
    </div>
</body>
</html>
';

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= 'From: proyectosecuador@ransa.net' . "\r\n" . // Remitente
           'Reply-To: proyectosecuador@ransa.net' . "\r\n" . // Responder a
           'X-Mailer: PHP/' . phpversion(); // Información del cliente de correo

           /*
// Enviar el correo
if(mail($to, $subject, $message, $headers)) {
    //echo 'El correo ha sido enviado';
} else {
    //echo 'El correo no pudo ser enviado';
}
*/
?>