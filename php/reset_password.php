<?php
$token = $_GET["token"];
?>

<form method="POST" action="process_reset.php">
    <input type="hidden" name="token" value="<?php echo $token; ?>">
    Nueva Contraseña: <input type="password" name="nueva_contrasena" required>
    <button type="submit">Cambiar</button>
</form>
