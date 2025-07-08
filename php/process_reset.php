<?php
include '../conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST["token"];
    $nueva_contrasena = password_hash($_POST["nueva_contrasena"], PASSWORD_DEFAULT);

    $sql = "SELECT ID_Usuario FROM UsuariosMaestro 
            WHERE Token_Recuperacion = ? AND Token_Expira > NOW()";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id_usuario);
        $stmt->fetch();

        $update = "UPDATE UsuariosMaestro SET Contrasena = ?, Token_Recuperacion = NULL, Token_Expira = NULL WHERE ID_Usuario = ?";
        $stmt2 = $conexion->prepare($update);
        $stmt2->bind_param("si", $nueva_contrasena, $id_usuario);
        if ($stmt2->execute()) {
            echo "Contraseña actualizada correctamente.";
        } else {
            echo "Error al actualizar contraseña.";
        }
    } else {
        echo "Token inválido o expirado.";
    }
}
?>
