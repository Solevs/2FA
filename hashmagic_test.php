<?php
session_start();
require_once __DIR__ . '/CSRFProtection.php';

$hashGenerado = '';
$resultadoValidacion = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRFProtection::verificarFormulario();

    $accion = $_POST['accion'] ?? '';

    if ($accion === 'generar') {
        $hashmagic = $_POST['hashmagic_generar'] ?? '';
        if ($hashmagic === '') {
            $resultadoValidacion = 'Debe ingresar una contraseña para generar el hash.';
        } else {
            $hashGenerado = password_hash($hashmagic, PASSWORD_DEFAULT);
        }
    }

    if ($accion === 'validar') {
        $hashmagic = $_POST['hashmagic_validar'] ?? '';
        $hashGuardado = $_POST['hash_guardado'] ?? '';

        if ($hashmagic === '' || $hashGuardado === '') {
            $resultadoValidacion = 'Debe ingresar la contraseña y el hash guardado.';
        } elseif (password_verify($hashmagic, $hashGuardado)) {
            $resultadoValidacion = 'HashMagic válido. La contraseña coincide con el hash.';
        } else {
            $resultadoValidacion = 'HashMagic inválido. La contraseña no coincide con el hash.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Prueba de HashMagic</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <h2>Interfaz HashMagic</h2>

        <?php if ($resultadoValidacion !== ''): ?>
            <p class="mensaje"><?= htmlspecialchars($resultadoValidacion) ?></p>
        <?php endif; ?>

        <h3>Generar hash</h3>
        <form method="POST" action="hashmagic_test.php">
            <?= CSRFProtection::campoHidden(); ?>
            <input type="hidden" name="accion" value="generar">

            <label>HashMagic:</label>
            <input type="password" name="hashmagic_generar">

            <button type="submit">Generar hash</button>
        </form>

        <?php if ($hashGenerado !== ''): ?>
            <p><strong>Hash generado:</strong></p>
            <p class="secreto"><?= htmlspecialchars($hashGenerado) ?></p>
        <?php endif; ?>

        <h3>Validar hash</h3>
        <form method="POST" action="hashmagic_test.php">
            <?= CSRFProtection::campoHidden(); ?>
            <input type="hidden" name="accion" value="validar">

            <label>HashMagic:</label>
            <input type="password" name="hashmagic_validar">

            <label>Hash guardado:</label>
            <input type="text" name="hash_guardado">

            <button type="submit">Validar hash</button>
        </form>

        <p><a href="registro.php">Volver al registro</a></p>
    </div>
</body>
</html>
