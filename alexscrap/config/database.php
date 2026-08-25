<?php
class Database {
    private $host     = 'localhost';
    private $db_name  = 'libScrapArteDB';
    private $username = 'root';
    private $password = '';          // XAMPP: vacío | WAMP: también vacío
    private $charset  = 'utf8mb4';

    private static $instance = null;

    /** Singleton PDO connection */
    public function conectar(): PDO {
        if (self::$instance !== null) {
            return self::$instance;
        }
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset={$this->charset}";
            $pdo = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            self::$instance = $pdo;
        } catch (PDOException $e) {
            http_response_code(500);
            die('<div style="font-family:sans-serif;padding:40px;color:#c0392b;">
                 <h2>Error de conexión a la base de datos</h2>
                 <p>Verifica que MySQL esté activo y que la base de datos <strong>libScrapArteDB</strong> exista.</p>
                 <code>' . htmlspecialchars($e->getMessage()) . '</code>
                 </div>');
        }
        return self::$instance;
    }
}
