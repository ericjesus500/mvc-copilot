<?php
namespace App\Helpers;
use PDO;

class ValidadorCodigo {
  private $pdo;

  public function __construct($pdo) {
    $this->pdo = $pdo;
  }

  public function validar($codigo, $tipo) {
    switch ($tipo) {
      case 'login':
        return $this->validarLogin($codigo);
      /*case 'venta':
        return $this->validarVenta($codigo);
      case 'compra':
        return $this->validarCompra($codigo);
      default:
        throw new Exception("Tipo de validación no reconocido: $tipo");*/
    }
  }

  public function validarLogin($codigo) {
    $stmt = $this->pdo->prepare("SELECT * FROM usuario 
    WHERE usuario_codigo_especial = :codigo");
    $stmt->execute(['codigo' => $codigo]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }
}
