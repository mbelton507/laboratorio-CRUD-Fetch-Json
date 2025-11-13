<?php
// Modelo/conexion.php
class DB {
    private $host = "localhost";
    private $db   = "productosdb";
    private $user = "root";
    private $pass = "";
    private $charset = "utf8mb4";

    private static $instancia = null;
    private $pdo;

    private function __construct() {
        $dsn = "mysql:host={$this->host};dbname={$this->db};charset={$this->charset}";
        $opciones = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        $this->pdo = new PDO($dsn, $this->user, $this->pass, $opciones);
    }

    public static function getConexion() {
        if (self::$instancia === null) {
            self::$instancia = new DB();
        }
        return self::$instancia->pdo;
    }

    public static function insertSeguro($sql, $params = []) {
        $pdo  = self::getConexion();
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $pdo->lastInsertId();
    }

    public static function updateSeguro($sql, $params = []) {
        $pdo  = self::getConexion();
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    public static function query($sql, $params = []) {
        $pdo  = self::getConexion();
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
