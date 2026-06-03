<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <h2>Acceso concedido</h2>
        <p>El usuario pasó usuario/contraseña y verificación 2FA.</p>
        <p>Esta pantalla solo se muestra después de validar correctamente el código temporal.</p>
        <p><a href="logout.php">Cerrar sesión</a></p>
    </div>
</body>
</html>
