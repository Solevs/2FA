<?php
session_start();

require_once __DIR__ . '/myConexionPDO.php';
require_once __DIR__ . '/CSRFProtection.php';
require_once __DIR__ . '/FormularioRegistro.php';

$db = new mod_db();
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRFProtection::verificarFormulario();

    $correo = FormularioRegistro::limpiarCorreo($_POST['correo'] ?? '');
    $hashmagic = $_POST['hashmagic'] ?? '';
    $usuario = $db->obtenerUsuarioPorCorreo($correo);

    if (!$usuario || !password_verify($hashmagic, $usuario->HashMagic)) {
        $mensaje = 'Correo o contraseña incorrectos.';
    } else {
        session_regenerate_id(true);
        $_SESSION['pre_2fa_user_id'] = (int) $usuario->id;

        if (empty($usuario->secret_2fa)) {
            header('Location: activar_2fa.php');
            exit;
        }

        header('Location: verificar_2fa.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio de Sesión</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <h2>Inicio de Sesión</h2>

        <?php if ($mensaje !== ''): ?>
            <p class="mensaje error"><?= htmlspecialchars($mensaje) ?></p>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <?= CSRFProtection::campoHidden(); ?>

            <label>Correo electrónico:</label>
            <input type="email" name="correo" required>

            <label>HashMagic:</label>
            <input type="password" name="hashmagic" required>

            <button type="submit">Entrar</button>
        </form>

        <p><a href="registro.php">Crear usuario</a></p>
    </div>
</body>
</html>
