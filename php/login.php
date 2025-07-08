<?php
session_start();
include 'C:\xampp\htdocs\ProyectoCali\Conexion\conexion.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //$correo = "ramirez144gk@gmail.com";
    //$contrasena ="Sistemas97";
   $correo = $_POST['correo'];
   $contrasena = $_POST['contrasena'];

    $sql = "SELECT * FROM usuariosmaestro WHERE Correo = :correo LIMIT 1";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
    $stmt->execute();

    if ($stmt->rowCount() == 1) {
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (password_verify($contrasena, $usuario['Contrasena'])) {
            $_SESSION['id_maestro'] = $usuario['ID_Maestro'];
            $_SESSION['nombre_maestro'] = $usuario['Nombre_Completo'];

            echo json_encode([
                "success"    => true,
                "contrasena" => $contrasena,
                "usuario"    => $usuario
            ]);
            
            exit;
        } else {
            echo json_encode(["success" => false, "message" => "Contraseña incorrecta"]);
            exit;
        }
    } else {
        echo json_encode(["success" => false, "message" => "Correo no registrado"]);
        exit;
    }
}
