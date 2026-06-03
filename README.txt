Laboratorio: Autenticación con 2FA en PHP

Archivos principales:
- registro.php: formulario de registro con Nombre, Apellido, Correo, HashMagic, Confirmar HashMagic y Sexo.
- FormularioRegistro.php: clase para sanitizar y validar datos del registro.
- login.php: valida correo y HashMagic con password_verify().
- activar_2fa.php: genera secret_2fa dinámicamente y muestra QR escaneable.
- verificar_2fa.php: valida el código temporal TOTP antes de permitir el acceso.
- home.php: pantalla protegida, solo entra si 2FA fue válido.
- logout.php: cierra sesión.
- hashmagic_test.php: interfaz para generar y validar hash de HashMagic.
- CSRFProtection.php: protección CSRF para formularios.
- estilos.css: CSS básico para mejorar la presentación.
- sql_setup.sql: crea la base, tabla usuarios y usuario de MySQL con privilegios limitados.

Pasos para probar:
1. Copiar la carpeta auth en C:\wamp64\www\auth.
2. Ejecutar sql_setup.sql en MySQL/phpMyAdmin con un usuario administrador.
3. Revisar config.bd.php y confirmar DB_NAME, DB_USER y DB_PASS.
4. Desde la carpeta auth ejecutar:
   composer install
   o:
   composer require sonata-project/google-authenticator
5. Abrir http://localhost/auth/registro.php y crear el usuario.
6. Entrar por http://localhost/auth/login.php.
7. Escanear el QR en activar_2fa.php con Google Authenticator.
8. Escribir el código temporal en verificar_2fa.php.
9. Confirmar que home.php solo abre después de validar 2FA.

Notas de seguridad:
- La aplicación usa auth_app y no root para conectarse a MySQL.
- auth_app solo tiene SELECT, INSERT y UPDATE sobre expedientes.usuarios.
- secret_2fa no se escribe manualmente en el registro.
- HashMagic se guarda con password_hash(), no como texto plano.
- Se usa CSRF en formularios.
