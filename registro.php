<?php
session_start();

require_once __DIR__ . '/myConexionPDO.php';
require_once __DIR__ . '/CSRFProtection.php';
require_once __DIR__ . '/FormularioRegistro.php';

$db = new mod_db();
$mensaje = '';
$tipoMensaje = 'error';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRFProtection::verificarFormulario();

    $nombre = FormularioRegistro::limpiarTexto($_POST['nombre'] ?? '');
    $apellido = FormularioRegistro::limpiarTexto($_POST['apellido'] ?? '');
    $correo = FormularioRegistro::limpiarCorreo($_POST['correo'] ?? '');
    $hashmagic = $_POST['hashmagic'] ?? '';
    $confirmarHashmagic = $_POST['confirmar_hashmagic'] ?? '';
    $sexo = $_POST['sexo'] ?? '';

    if (!FormularioRegistro::camposCompletos([$nombre, $apellido, $correo, $hashmagic, $confirmarHashmagic, $sexo])) {
        $mensaje = 'Todos los campos son obligatorios.';
    } elseif (!FormularioRegistro::validarCorreo($correo)) {
        $mensaje = 'El correo electrónico no es válido.';
    } elseif (!FormularioRegistro::validarSexo($sexo)) {
        $mensaje = 'El sexo debe ser M o F.';
    } elseif (!FormularioRegistro::contrasenasCoinciden($hashmagic, $confirmarHashmagic)) {
        $mensaje = 'Las contraseñas no coinciden.';
    } elseif (!FormularioRegistro::validarLongitudContrasena($hashmagic)) {
        $mensaje = 'HashMagic debe tener mínimo 6 caracteres.';
    } elseif ($db->obtenerUsuarioPorCorreo($correo)) {
        $mensaje = 'Ese correo electrónico ya está registrado.';
    } else {
        // HashMagic se guarda encriptado, nunca como texto plano.
        $hashEncriptado = password_hash($hashmagic, PASSWORD_DEFAULT);

        $datos = [
            'Nombre' => $nombre,
            'Apellido' => $apellido,
            'Correo' => $correo,
            'HashMagic' => $hashEncriptado,
            'Sexo' => $sexo,
            'secret_2fa' => null
        ];

        if ($db->insertSeguro('usuarios', $datos)) {
            CSRFProtection::regenerarToken();
            $mensaje = 'Usuario registrado correctamente. Ahora puede iniciar sesión.';
            $tipoMensaje = 'exito';
        } else {
            $mensaje = 'No se pudo registrar el usuario.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <h2>Formulario de Registro</h2>

        <?php if ($mensaje !== ''): ?>
            <p class="mensaje <?= htmlspecialchars($tipoMensaje) ?>"><?= htmlspecialchars($mensaje) ?></p>
        <?php endif; ?>

        <form method="POST" action="registro.php">
            <?= CSRFProtection::campoHidden(); ?>

            <label>Nombre:</label>
            <input type="text" name="nombre" required>

            <label>Apellido:</label>
            <input type="text" name="apellido" required>

            <label>Correo electrónico:</label>
            <input type="email" name="correo" required>

            <label>HashMagic:</label>
            <input type="password" name="hashmagic" required>

            <label>Confirmar HashMagic:</label>
            <input type="password" name="confirmar_hashmagic" required>

            <label>Sexo:</label>
            <select name="sexo" required>
                <option value="">Seleccione</option>
                <option value="M">M</option>
                <option value="F">F</option>
            </select>

            <!-- secret_2fa no se llena manualmente. Se genera en activar_2fa.php -->

            <button type="submit">Registrar</button>
        </form>

        <p><a href="login.php">Ir al inicio de sesión</a></p>
        <p><a href="hashmagic_test.php">Probar HashMagic</a></p>
    </div>
</body>
</html>
