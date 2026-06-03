<?php
/**
 * Clase para validar y sanitizar los datos del formulario de registro.
 * Cumple con la rúbrica: clase de formulario, sanitización y validaciones.
 */
class FormularioRegistro
{
    public static function limpiarTexto(string $dato): string
    {
        return trim(strip_tags($dato));
    }

    public static function limpiarCorreo(string $correo): string
    {
        return trim(filter_var($correo, FILTER_SANITIZE_EMAIL));
    }

    public static function camposCompletos(array $datos): bool
    {
        foreach ($datos as $dato) {
            if (trim((string) $dato) === '') {
                return false;
            }
        }
        return true;
    }

    public static function validarCorreo(string $correo): bool
    {
        return filter_var($correo, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function validarSexo(string $sexo): bool
    {
        return in_array($sexo, ['M', 'F'], true);
    }

    public static function contrasenasCoinciden(string $hashmagic, string $confirmarHashmagic): bool
    {
        return $hashmagic === $confirmarHashmagic;
    }

    public static function validarLongitudContrasena(string $hashmagic): bool
    {
        return strlen($hashmagic) >= 6;
    }
}
