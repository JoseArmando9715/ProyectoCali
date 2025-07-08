<?php
include '../conexion.php';
include 'send_mail.php'; // Archivo para enviar el correo

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST["correo"];
    $token = bin2hex(random_bytes(16));
    $expira = date("Y-m-d H:i:s", strtotime("+30 minutes"));

    $sql = "UPDATE UsuariosMaestro SET Token_Recuperacion = ?, Token_Expira = ? WHERE Correo = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sss", $token, $expira, $correo);
    if ($stmt->execute()) {
        $enlace = "https://tusitio.com/auth/reset_password.php?token=$token";
        enviarCorreo($correo, $enlace);
        echo "Se ha enviado un correo con instrucciones.";
    } else {
        echo "Error al generar token.";
    }
}
?>
