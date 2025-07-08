<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sistemasescolar";

try {
    $conexion = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  //  echo "Conexión exitosa";
} catch(PDOException $e) {
    echo "Error en la conexión: " . $e->getMessage();
}
?>
