<?php
require_once __DIR__ . '/config.bd.php';

class mod_db
{
    private PDO $conexion;
    private int $perpage = 5;
    private int $total = 0;
    private bool $debug = false;

    public function __construct()
    {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

        try {
            $this->conexion = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            if ($this->debug) {
                die('Error de conexión: ' . $e->getMessage());
            }
            die('No se pudo conectar con la base de datos.');
        }
    }

    public function getConexion(): PDO
    {
        return $this->conexion;
    }

    public function disconnect(): void
    {
        $this->conexion = null;
    }

    private function validarIdentificador(string $nombre): bool
    {
        return preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $nombre) === 1;
    }

    private function validarTablaYColumnas(string $tabla, array $columnas): bool
    {
        if (!$this->validarIdentificador($tabla)) {
            return false;
        }

        foreach ($columnas as $columna) {
            if (!$this->validarIdentificador($columna)) {
                return false;
            }
        }

        return true;
    }

    public function insertSeguro(string $tabla, array $data): bool
    {
        if (empty($data) || !$this->validarTablaYColumnas($tabla, array_keys($data))) {
            return false;
        }

        $columnas = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO $tabla ($columnas) VALUES ($placeholders)";

        try {
            $stmt = $this->conexion->prepare($sql);
            foreach ($data as $key => $value) {
                $stmt->bindValue(":$key", $value);
            }
            return $stmt->execute();
        } catch (PDOException $e) {
            if ($this->debug) {
                echo 'Error en INSERT: ' . $e->getMessage();
            }
            return false;
        }
    }

    public function updateSeguro(string $tabla, array $data, array $condiciones): bool
    {
        if (empty($data) || empty($condiciones)) {
            return false;
        }

        $todasLasColumnas = array_merge(array_keys($data), array_keys($condiciones));
        if (!$this->validarTablaYColumnas($tabla, $todasLasColumnas)) {
            return false;
        }

        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "$key = :$key";
        }

        $where = [];
        foreach ($condiciones as $key => $value) {
            $where[] = "$key = :cond_$key";
        }

        $sql = "UPDATE $tabla SET " . implode(', ', $set) . " WHERE " . implode(' AND ', $where);

        try {
            $stmt = $this->conexion->prepare($sql);

            foreach ($data as $key => $value) {
                $stmt->bindValue(":$key", $value);
            }

            foreach ($condiciones as $key => $value) {
                $stmt->bindValue(":cond_$key", $value);
            }

            return $stmt->execute();
        } catch (PDOException $e) {
            if ($this->debug) {
                echo 'Error en UPDATE: ' . $e->getMessage();
            }
            return false;
        }
    }

    public function log(string $correo): ?object
    {
        return $this->obtenerUsuarioPorCorreo($correo);
    }

    public function obtenerUsuarioPorCorreo(string $correo): ?object
    {
        try {
            $sql = 'SELECT * FROM usuarios WHERE Correo = :correo LIMIT 1';
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':correo', $correo, PDO::PARAM_STR);
            $stmt->execute();
            $usuario = $stmt->fetch(PDO::FETCH_OBJ);
            return $usuario ?: null;
        } catch (PDOException $e) {
            return null;
        }
    }

    public function obtenerUsuarioPorId(int $id): ?object
    {
        try {
            $sql = 'SELECT * FROM usuarios WHERE id = :id LIMIT 1';
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $usuario = $stmt->fetch(PDO::FETCH_OBJ);
            return $usuario ?: null;
        } catch (PDOException $e) {
            return null;
        }
    }

    public function guardarSecret2FA(int $usuarioId, string $secret): bool
    {
        return $this->updateSeguro('usuarios', ['secret_2fa' => $secret], ['id' => $usuarioId]);
    }

    public function executeQuery(string $sql, array $params = []): ?PDOStatement
    {
        try {
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            if ($this->debug) {
                echo 'Error: ' . $e->getMessage();
            }
            return null;
        }
    }

    public function nums(string $sql = '', ?PDOStatement $stmt = null): int
    {
        if ($sql !== '') {
            $stmt = $this->executeQuery($sql);
        }

        $this->total = $stmt ? $stmt->rowCount() : 0;
        return $this->total;
    }

    public function objects(?PDOStatement $stmt = null): ?object
    {
        return $stmt ? $stmt->fetch(PDO::FETCH_OBJ) : null;
    }

    public function Arreglos(string $sql = ''): array
    {
        $stmt = $this->executeQuery($sql);
        return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    }

    public function insert_id(): string
    {
        return $this->conexion->lastInsertId();
    }
}
