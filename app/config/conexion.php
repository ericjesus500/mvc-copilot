<?php
namespace App\Config;
use PDO;
use PDOException;

class Conexion {
  private static $host = '127.0.0.1';
  private static $puerto = '3306';
  private static $bd = 'gescwash';
  private static $usuario = 'admin';
  private static $password = 'admin';
  private static $pdo = null;

  public static function getConexion() {
    if (self::$pdo === null) {
      try {
        $dsn = "mysql:host=" . self::$host . ";port=" . self::$puerto . ";dbname=" . self::$bd . ";charset=utf8mb4";
        $opciones = [
          PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
          PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
          PDO::ATTR_EMULATE_PREPARES => false
        ];
        self::$pdo = new PDO($dsn, self::$usuario, self::$password, $opciones);
      } catch (PDOException $e) {
        die("🔒 Error al conectar a la base de datos: " . $e->getMessage());
      }
    }

    return self::$pdo;
  }
}
