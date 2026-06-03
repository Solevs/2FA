# Laboratorio de Autenticación con 2FA en PHP

![PHP](https://img.shields.io/badge/PHP-8.x-blue)
![MySQL](https://img.shields.io/badge/MySQL-Database-orange)
![Composer](https://img.shields.io/badge/Composer-Dependency%20Manager-brown)
![2FA](https://img.shields.io/badge/2FA-Google%20Authenticator-green)
![Estado](https://img.shields.io/badge/Estado-Completado-success)

---

## Universidad Tecnológica de Panamá

**Facultad:** Facultad de Ingeniería en Sistemas  
**Curso:** Desarrollo de Software VII  
**Laboratorio:** Autenticación con 2FA  
**Estudiantes:** Ahmed Diaz y Jorge Osorio
**Instructor:** Ing. Irina Fong  
**Periodo:** I Semestre 2026  

---

## Descripción del Proyecto

Este laboratorio implementa un sistema de autenticación en PHP con soporte para autenticación de dos factores, conocida como 2FA.

El sistema permite registrar usuarios, iniciar sesión con correo electrónico y contraseña, generar un secreto 2FA de forma dinámica, mostrar un código QR para Google Authenticator y validar el código temporal antes de permitir el acceso completo al sistema.

También se implementan medidas de seguridad como:

- Usuario de base de datos con privilegios mínimos.
- Hash de contraseña usando `password_hash()`.
- Validación de contraseña usando `password_verify()`.
- Tokens Anti-CSRF.
- Sanitización de datos.
- Validaciones del lado del servidor y del frontend.
- Control de sesiones antes y después de 2FA.
- Código QR compatible con Google Authenticator.
- Interfaz para generar y validar HashMagic.

---

## Objetivo del Laboratorio

Comprender la importancia de la autenticación de dos factores e implementar un sistema de autenticación seguro utilizando PHP, MySQL, Composer y Google Authenticator.

---

## Tecnologías Utilizadas

- PHP 8.x
- MySQL
- Apache / WAMP
- Composer
- Google Authenticator
- Librería `sonata-project/google-authenticator`
- HTML5
- CSS3

---

## Librería Utilizada

Para generar el secreto 2FA y validar los códigos temporales se utiliza la librería:

```bash
composer require sonata-project/google-authenticator
```

---

## Estructura del Proyecto

```txt
auth/
│
├── activar_2fa.php
├── config.bd.php
├── CSRFProtection.php
├── estilos.css
├── FormularioRegistro.php
├── hashmagic_test.php
├── home.php
├── login.php
├── logout.php
├── myConexionPDO.php
├── README.md
├── registro.php
├── sql_setup.sql
├── verificar_2fa.php
│
├── composer.json
├── composer.lock
│
└── vendor/
```

---

## Descripción de Archivos

| Archivo | Descripción |
|---|---|
| `registro.php` | Formulario para registrar usuarios con nombre, apellido, correo, HashMagic y sexo. |
| `login.php` | Pantalla de inicio de sesión con correo y HashMagic. |
| `activar_2fa.php` | Genera el secreto 2FA, lo guarda en la base de datos y muestra el código QR. |
| `verificar_2fa.php` | Permite ingresar el código temporal generado por Google Authenticator. |
| `home.php` | Página protegida a la que solo se accede después de validar el 2FA. |
| `logout.php` | Cierra la sesión del usuario. |
| `myConexionPDO.php` | Clase de conexión PDO y métodos para consultar, insertar y actualizar usuarios. |
| `config.bd.php` | Configuración de conexión a la base de datos. |
| `CSRFProtection.php` | Clase encargada de generar y verificar tokens Anti-CSRF. |
| `FormularioRegistro.php` | Clase con métodos estáticos para sanitizar y validar los datos del registro. |
| `hashmagic_test.php` | Interfaz para generar y validar hashes de prueba. |
| `estilos.css` | Archivo de estilos para mejorar el diseño del login, registro y formularios. |
| `sql_setup.sql` | Script SQL para crear base de datos, tabla y usuario con privilegios mínimos. |

---

## Base de Datos

La base de datos utilizada en este laboratorio es:

```sql
expedientes
```

La tabla principal es:

```sql
usuarios
```

### Estructura de la Tabla `usuarios`

```sql
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(100) NOT NULL,
    Apellido VARCHAR(100) NOT NULL,
    Correo VARCHAR(150) NOT NULL UNIQUE,
    HashMagic VARCHAR(255) NOT NULL,
    Sexo CHAR(1) NOT NULL,
    secret_2fa VARCHAR(255) NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## Usuario de Base de Datos con Privilegios Mínimos

Para cumplir con el criterio de seguridad, la aplicación no utiliza el superusuario `root`.

Se creó un usuario limitado llamado:

```txt
auth_app
```

Este usuario solo tiene permisos mínimos sobre la tabla `usuarios`:

- `SELECT`
- `INSERT`
- `UPDATE`

### Creación del Usuario

```sql
CREATE USER IF NOT EXISTS 'auth_app'@'localhost' IDENTIFIED BY 'AuthApp_2026!';
```

### Asignación de Privilegios

```sql
GRANT SELECT, INSERT, UPDATE ON expedientes.usuarios TO 'auth_app'@'localhost';
```

### Aplicar Cambios

```sql
FLUSH PRIVILEGES;
```

### Ver los Privilegios Concedidos

Este comando permite comprobar en pantalla los privilegios del usuario creado:

```sql
SHOW GRANTS FOR 'auth_app'@'localhost';
```

Resultado esperado:

```sql
GRANT SELECT, INSERT, UPDATE ON `expedientes`.`usuarios` TO `auth_app`@`localhost`
```

---

## Configuración de Conexión

El archivo `config.bd.php` contiene los datos de conexión:

```php
const DB_HOST = 'localhost';
const DB_NAME = 'expedientes';
const DB_USER = 'auth_app';
const DB_PASS = 'AuthApp_2026!';
```

Esto demuestra que el sistema no se conecta como `root`, sino con un usuario limitado.

---

## Formulario de Registro

El formulario de registro se encuentra en:

```txt
registro.php
```

Campos incluidos:

- Nombre
- Apellido
- Correo electrónico
- HashMagic
- Confirmar HashMagic
- Sexo

El campo `secret_2fa` no se llena manualmente en el formulario. Este campo se genera dinámicamente cuando el usuario activa la autenticación 2FA.

---

## Validaciones del Registro

El sistema valida:

- Campos requeridos.
- Correo electrónico válido.
- Correo no duplicado.
- HashMagic y confirmación coincidentes.
- Longitud mínima de contraseña.
- Sexo válido: `M` o `F`.

Ejemplo de validación de contraseña coincidente:

```php
if ($hashmagic !== $confirmar_hashmagic) {
    $mensaje = "Las contraseñas no coinciden.";
}
```

---

## Validación de Correo y Usuario Duplicado

El correo electrónico funciona como nombre de usuario.

Durante el registro, el sistema revisa que el correo no exista previamente en la tabla `usuarios`.

Esto evita que dos usuarios tengan el mismo correo registrado.

Ejemplo lógico:

```php
$usuarioExistente = $db->obtenerUsuarioPorCorreo($correo);

if ($usuarioExistente) {
    $mensaje = "El correo ya está registrado.";
}
```

---

## Validaciones del Lado del Frontend

El formulario utiliza validaciones HTML básicas:

```html
<input type="email" name="correo" required>
<input type="password" name="hashmagic" required>
<input type="password" name="confirmar_hashmagic" required>
<select name="sexo" required>
```

Estas validaciones ayudan a detectar errores antes de enviar los datos al servidor.

---

## Sanitización de Datos

La sanitización se realiza en:

```txt
FormularioRegistro.php
```

La clase contiene métodos estáticos para limpiar y validar los datos.

### Métodos principales

```php
limpiarTexto()
limpiarCorreo()
validarCorreo()
validarSexo()
camposCompletos()
contrasenasCoinciden()
validarLongitudHashMagic()
```

### Ejemplo

```php
public static function limpiarTexto($dato)
{
    return trim(htmlspecialchars(strip_tags($dato), ENT_QUOTES, 'UTF-8'));
}
```

Este método ayuda a prevenir ataques XSS eliminando etiquetas HTML y convirtiendo caracteres especiales en entidades seguras.

---

## Clase FormularioRegistro

El archivo `FormularioRegistro.php` tiene una clase encargada de validar y sanitizar los datos del formulario.

Cada método tiene una responsabilidad específica.

Ejemplo:

```php
class FormularioRegistro
{
    public static function limpiarTexto($dato)
    {
        return trim(htmlspecialchars(strip_tags($dato), ENT_QUOTES, 'UTF-8'));
    }

    public static function limpiarCorreo($correo)
    {
        return filter_var(trim($correo), FILTER_SANITIZE_EMAIL);
    }

    public static function validarCorreo($correo)
    {
        return filter_var($correo, FILTER_VALIDATE_EMAIL);
    }

    public static function validarSexo($sexo)
    {
        return $sexo === 'M' || $sexo === 'F';
    }

    public static function contrasenasCoinciden($pass1, $pass2)
    {
        return $pass1 === $pass2;
    }
}
```

---

## HashMagic

El campo `HashMagic` representa la contraseña del usuario.

La contraseña no se guarda en texto plano. Se encripta usando:

```php
password_hash()
```

Ejemplo:

```php
$hashEncriptado = password_hash($hashmagic, PASSWORD_DEFAULT);
```

Para validar la contraseña en el login se utiliza:

```php
password_verify()
```

Ejemplo:

```php
password_verify($hashmagic, $usuario->HashMagic)
```

---

## Interfaz para Generar y Validar HashMagic

El archivo:

```txt
hashmagic_test.php
```

permite probar:

- Generar un hash.
- Validar una contraseña contra un hash existente.

Esta pantalla sirve como evidencia de la creación y validación de HashMagic.

---

## Protección Anti-CSRF

La protección CSRF se encuentra en:

```txt
CSRFProtection.php
```

Esta clase genera un token aleatorio y lo incluye en los formularios.

Ejemplo de campo oculto:

```php
<?= CSRFProtection::campoHidden(); ?>
```

Antes de procesar un formulario, el sistema verifica el token:

```php
CSRFProtection::verificarFormulario();
```

Esto protege contra ataques CSRF, ya que el atacante no puede conocer el token generado en la sesión del usuario.

---

## Flujo de Autenticación

El flujo principal del sistema es:

```txt
registro.php
    ↓
login.php
    ↓
activar_2fa.php
    ↓
verificar_2fa.php
    ↓
home.php
```

---

## Flujo Detallado del Sistema

### 1. Registro

El usuario llena el formulario en:

```txt
registro.php
```

El sistema valida los datos, sanitiza la información y guarda el usuario en la base de datos.

En este punto:

```txt
secret_2fa = NULL
```

---

### 2. Inicio de Sesión

El usuario ingresa con:

- Correo electrónico.
- HashMagic.

Esto ocurre en:

```txt
login.php
```

Si las credenciales son correctas, se crea una sesión temporal:

```php
$_SESSION['pre_2fa_user_id']
```

Esta sesión indica que el usuario ya pasó la primera fase de autenticación, pero todavía no tiene acceso completo.

---

### 3. Activación de 2FA

Si el usuario no tiene un secreto 2FA, el sistema lo envía a:

```txt
activar_2fa.php
```

Ahí se genera el secreto:

```php
$secret = $g->generateSecret();
```

Luego se guarda en la base de datos:

```php
$db->guardarSecret2FA($usuario_id, $secret);
```

Después se genera el QR para Google Authenticator.

---

### 4. Generación del Código QR

El QR se genera usando una URL con formato:

```txt
otpauth://totp/
```

Ejemplo del código:

```php
$otpauth = "otpauth://totp/" 
         . rawurlencode($app . ":" . $correo)
         . "?secret=" . rawurlencode($secret)
         . "&issuer=" . rawurlencode($app)
         . "&algorithm=SHA1"
         . "&digits=6"
         . "&period=30";

$qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($otpauth);
```

Este formato permite que Google Authenticator pueda leer el QR correctamente.

---

### 5. Verificación del Código Temporal

Después de escanear el QR, el usuario ingresa el código de 6 dígitos en:

```txt
verificar_2fa.php
```

El sistema valida el código con:

```php
$g->checkCode($secret, $codigo)
```

Si el código es correcto, se crea la sesión definitiva:

```php
$_SESSION['usuario_id']
```

Luego se permite el acceso a:

```txt
home.php
```

---

## Control de Sesiones

El sistema utiliza dos fases de sesión.

### Sesión temporal

```php
$_SESSION['pre_2fa_user_id']
```

Se crea después de validar correo y contraseña.

### Sesión definitiva

```php
$_SESSION['usuario_id']
```

Se crea únicamente después de validar correctamente el código 2FA.

Esto evita que un usuario entre al sistema sin completar el segundo factor.

---

## Acceso Protegido

La página protegida es:

```txt
home.php
```

Solo se puede acceder si existe:

```php
$_SESSION['usuario_id']
```

Si alguien intenta entrar directamente sin iniciar sesión o sin validar 2FA, el sistema lo redirige al login.

---

## Instalación del Proyecto

### 1. Clonar el repositorio

```bash
git clone URL_DEL_REPOSITORIO
```

### 2. Entrar a la carpeta del proyecto

```bash
cd auth
```

### 3. Instalar dependencias

```bash
composer install
```

Si no existe `composer.json`, ejecutar:

```bash
composer require sonata-project/google-authenticator
```

### 4. Ejecutar el script SQL

Importar o ejecutar el archivo:

```txt
sql_setup.sql
```

en phpMyAdmin o en consola MySQL.

### 5. Verificar conexión

Revisar que `config.bd.php` tenga los datos correctos:

```php
const DB_HOST = 'localhost';
const DB_NAME = 'expedientes';
const DB_USER = 'auth_app';
const DB_PASS = 'AuthApp_2026!';
```

### 6. Abrir el sistema

En el navegador:

```txt
http://localhost/auth/registro.php
```

---

## Pruebas Realizadas

### Registro de usuario

Se comprobó que el sistema permite registrar usuarios con datos válidos.

### Validación de correo duplicado

Se comprobó que el sistema no permite registrar dos usuarios con el mismo correo.

### Validación de contraseñas coincidentes

Se comprobó que el sistema rechaza el registro si `HashMagic` y su confirmación no coinciden.

### Inicio de sesión

Se comprobó que el usuario puede iniciar sesión con correo y HashMagic correctos.

### Activación 2FA

Se comprobó que el sistema genera un secreto 2FA y muestra un QR válido.

### Google Authenticator

Se comprobó que el QR puede ser escaneado en Google Authenticator.

### Código correcto

Se comprobó que el sistema permite acceso si el código 2FA es válido.

### Código incorrecto

Se comprobó que el sistema deniega acceso si el código 2FA es incorrecto.

### CSRF

Se comprobó que los formularios tienen token CSRF y que el sistema valida dicho token antes de procesar datos.

---

## Evidencias del Laboratorio

### Formulario de registro

![Formulario de registro](docs/img/registro.png)

---

### Validación de correo duplicado

![Validación de correo duplicado](docs/img/correoregistrado.png)

---

### Validación de contraseñas coincidentes

![Validación de contraseñas coincidentes](docs/img/validacion.png)

---

### Inicio de sesión

![Inicio de sesión](docs/img/login.png)

---

### Activación de 2FA con código QR

![Activación 2FA con QR](docs/img/2fa.png)

---

### Cuenta agregada en Google Authenticator

![Google Authenticator](docs/img/google.png)

---

### Pantalla de verificación 2FA

![Verificación 2FA](docs/img/verificar.png)

---

### Acceso concedido

![Acceso concedido](docs/img/concedido.png)

---

### Acceso denegado por código incorrecto

![Código incorrecto](docs/img/denegado.png)

---

### Interfaz para generar HashMagic

![Interfaz HashMagic](docs/img/hash.png)

---

### Validación correcta de HashMagic

![HashMagic válido](docs/img/hashcorrecto.png)

---

### Clase FormularioRegistro

![Clase FormularioRegistro](docs/img/formulario.png)

---

### Clase CSRFProtection

![Clase CSRFProtection](docs/img/protection.png)

---

### Usuario de base de datos con privilegios mínimos

![Privilegios mínimos auth_app](docs/img/user.png)

---

### Tabla usuarios registrando datos

![Tabla usuarios](docs/img/usuarios.png)

---


## Seguridad Implementada

| Medida | Implementación |
|---|---|
| Contraseña encriptada | `password_hash()` |
| Validación de contraseña | `password_verify()` |
| Protección CSRF | `CSRFProtection.php` |
| Sanitización | `FormularioRegistro.php` |
| Usuario BD limitado | `auth_app` |
| Segundo factor | Google Authenticator |
| Código temporal | TOTP |
| Control de acceso | Sesiones `pre_2fa_user_id` y `usuario_id` |
| Validación de correo duplicado | Consulta previa en la tabla `usuarios` |
| Diseño visual | `estilos.css` |

---

## Conclusión

El laboratorio permitió implementar un sistema de autenticación con dos factores en PHP, aplicando buenas prácticas de seguridad como el uso de contraseñas hasheadas, validación de datos, sanitización, protección Anti-CSRF, control de sesiones y conexión a base de datos mediante un usuario con privilegios mínimos.

El sistema no concede acceso completo únicamente con correo y contraseña, sino que solicita un segundo factor mediante Google Authenticator. Esto mejora la seguridad del proceso de autenticación y reduce el riesgo de acceso no autorizado.

---

