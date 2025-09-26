<?php
namespace App\Models;
use App\Config\Conexion;
use App\Helpers\SeguridadClaves;
use PDO;

class Licencia {
  private $pdo;

  public function __construct() {
    $this->pdo = Conexion::getConexion();
  }

  // 🔍 Verifica si una clave legible coincide con alguna hash pendiente
  public function validarClave($claveIngresada) {
    $stmt = $this->pdo->prepare("SELECT * FROM claves_licencia WHERE clave_estado = 'pendiente'");
    $stmt->execute();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
      if (SeguridadClaves::verificar($claveIngresada, $row['clave_activacion'])) {
        return $row; // Clave válida encontrada
      }
    }

    return false; // Si -> Ninguna coincidencia es encontrada
  }

  // ✅ Marca la clave como usada y registra la fecha de uso
  public function marcarClaveUsada($id_clave) {
    $stmt = $this->pdo->prepare("
      UPDATE claves_licencia 
      SET clave_estado = 'usada', clave_fecha_uso = NOW() 
      WHERE id = :id
    ");
    return $stmt->execute(['id' => $id_clave]);
  }

  // 📦 Devuelve todos los datos de una clave específica según su ID
  public function obtenerDetalle($id) {
    $stmt = $this->pdo->prepare("SELECT * FROM claves_licencia WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }
}
