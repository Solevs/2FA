<?php
session_start();

require_once __DIR__ . '/myConexionPDO.php';
require_once __DIR__ . '/vendor/autoload.php';

use Sonata\GoogleAuthenticator\GoogleAuthenticator;

if (!isset($_SESSION['pre_2fa_user_id'])) {
    header('Location: login.php');
    exit;
}

$db = new mod_db();
$usuario = $db->obtenerUsuarioPorId((int) $_SESSION['pre_2fa_user_id']);

if (!$usuario) {
    session_destroy();
    die('Usuario no encontrado. Inicie sesión nuevamente.');
}

$g = new GoogleAuthenticator();

if (empty($usuario->secret_2fa)) {
    $secret = $g->generateSecret();
    $db->guardarSecret2FA((int) $usuario->id, $secret);
} else {
    $secret = $usuario->secret_2fa;
}

$app = 'MiSistemaPHP2FA';
$correo = $usuario->Correo;

// URL interna que Google Authenticator entiende.
// Se genera manualmente para que el QR pueda escanearse correctamente.
$otpauth = 'otpauth://totp/'
         . rawurlencode($app . ':' . $correo)
         . '?secret=' . rawurlencode($secret)
         . '&issuer=' . rawurlencode($app)
         . '&algorithm=SHA1'
         . '&digits=6'
         . '&period=30';

$qr_url = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($otpauth);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Activar 2FA</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <h2>Activar Autenticación de Dos Factores</h2>

        <p>Escanee este código QR con Google Authenticator.</p>
        <img class="qr" src="<?= htmlspecialchars($qr_url) ?>" alt="Código QR 2FA">

        <p>Si no puede escanear el QR, ingrese este secreto manualmente:</p>
        <p class="secreto"><strong><?= htmlspecialchars($secret) ?></strong></p>

        <p><a href="verificar_2fa.php">Continuar a verificar código</a></p>
    </div>
</body>
</html>
