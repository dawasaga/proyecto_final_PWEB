<?php
declare(strict_types=1);

/**
 * Configuración y gestión de la conexión PDO a MySQL.
 */
class Database
{
    private string $host = 'sql106.byethost7.com';
    private string $dbName = 'b7_43607916_proypweb';
    private string $username = 'b7_43607916';
    private string $password = 'kevin20251106';
    private ?PDO $conn = null;

    /**
     * Establece y devuelve la instancia PDO de conexión.
     *
     * @throws RuntimeException Si falla la conexión con la base de datos.
     */
    public function getConnection(): PDO
    {
        if ($this->conn instanceof PDO) {
            return $this->conn;
        }

        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            $this->host,
            $this->dbName
        );

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            return $this->conn;
        } catch (PDOException $e) {
            error_log('Error de conexión PDO: ' . $e->getMessage());
            throw new RuntimeException('No se pudo establecer conexión con la base de datos.');
        }
    }
}
