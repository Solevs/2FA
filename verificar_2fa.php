<?php
session_start();

require_once __DIR__ . '/myConexionPDO.php';
require_once __DIR__ . '/CSRFProtection.php';
require_once __DIR__ . '/vendor/autoload.php';

use Sonata\GoogleAuthenticator\GoogleAuthenticator;

if (!isset($_SESSION['pre_2fa_user_id'])) {
    header('Location: login.php');
    exit;
}

$db = new mod_db();
$usuario = $db->obtenerUsuarioPorId((int) $_SESSION['pre_2fa_user_id']);
$mensaje = '';

if (!$usuario || empty($usuario->secret_2fa)) {
    header('Location: activar_2fa.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRFProtection::verificarFormulario();

    $codigo = trim($_POST['codigo_2fa'] ?? '');
    $g = new GoogleAuthenticator();

    if ($g->checkCode($usuario->secret_2fa, $codigo)) {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = (int) $usuario->id;
        unset($_SESSION['pre_2fa_user_id']);
        header('Location: home.php');
        exit;
    }

    $mensaje = 'Código incorrecto. Acceso denegado.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verificación 2FA</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <h2>Verificación 2FA</h2>

        <?php if ($mensaje !== ''): ?>
            <p class="mensaje error"><?= htmlspecialchars($mensaje) ?></p>
        <?php endif; ?>

        <form method="POST" action="verificar_2fa.php">
            <?= CSRFProtection::campoHidden(); ?>

            <label>Código de Google Authenticator:</label>
            <input type="text" name="codigo_2fa" maxlength="6" pattern="[0-9]{6}" required>

            <button type="submit">Verificar</button>
        </form>
    </div>
</body>
</html>
