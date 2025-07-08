<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';

function enviarCorreo($correoDestino, $enlace) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.tucorreo.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'tucorreo@dominio.com';
        $mail->Password = 'tu_clave';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('tucorreo@dominio.com', 'Sistema Escolar');
        $mail->addAddress($correoDestino);
        $mail->isHTML(true);
        $mail->Subject = 'Recupera tu contraseña';
        $mail->Body = "Haz clic en el siguiente enlace para cambiar tu contraseña:<br><a href='$enlace'>$enlace</a>";

        $mail->send();
    } catch (Exception $e) {
        echo "Error al enviar el correo: {$mail->ErrorInfo}";
    }
}
?>
