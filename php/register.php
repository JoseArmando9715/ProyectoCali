<?php
include 'C:\xampp\htdocs\ProyectoCali\Conexion\conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_maestro = $_POST["idMaestro"];
    $nombreCom = $_POST["nombre"];
    $correo = $_POST["correo"];
    $password = password_hash($_POST["contrasena"], PASSWORD_DEFAULT);
   
    $sql = "INSERT INTO usuariosmaestro (ID_Maestro, Nombre_Completo, Correo, Contrasena ) 
            VALUES (:id_maestro, :nombreCom, :correo, :contrasena )";

    $stmt = $conexion->prepare($sql);

    $stmt->bindParam(':id_maestro', $id_maestro, PDO::PARAM_INT);
    $stmt->bindParam(':nombreCom', $nombreCom, PDO::PARAM_STR);
    $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
    $stmt->bindParam(':contrasena', $password, PDO::PARAM_STR);
    

    if ($stmt->execute()) {
        //echo "Registro exitoso.";
        header("Location: ../");
        exit();
    } else {
        echo "Error al registrar.";
    }
}
?>
