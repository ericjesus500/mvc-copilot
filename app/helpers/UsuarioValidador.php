<?php
namespace App\Helpers;
class UsuarioValidador {
  private $pdo;

  public function __construct($pdo) {
    $this->pdo = $pdo;
  }

  // 📧 Validar correo
  public function correoYaExiste($email, $excluirId = null) {
    $sql = "SELECT COUNT(*) FROM usuario WHERE usuario_email = :email";

    if ($excluirId !== null) {
      $sql .= " AND usuario_id != :id";
    }

    $stmt = $this->pdo->prepare($sql);
    $stmt->bindValue(':email', $email);

    if ($excluirId !== null) {
      $stmt->bindValue(':id', $excluirId);
    }

    $stmt->execute();
    return $stmt->fetchColumn() > 0;
  }

  // 🪪 Validar documento (DNI/RUC/Pasaporte)
  public function documentoYaExiste($documento, $excluirId = null) {
    $sql = "SELECT COUNT(*) FROM usuario WHERE usuario_documento = :doc";

    if ($excluirId !== null) {
      $sql .= " AND usuario_id != :id";
    }

    $stmt = $this->pdo->prepare($sql);
    $stmt->bindValue(':doc', $documento);

    if ($excluirId !== null) {
      $stmt->bindValue(':id', $excluirId);
    }

    $stmt->execute();
    return $stmt->fetchColumn() > 0;
  }

  // 👤 Validar nombre de usuario (campo `usuario`)
  public function usuarioYaExiste($usuario, $excluirId = null) {
    $sql = "SELECT COUNT(*) FROM usuario WHERE usuario = :usuario";

    if ($excluirId !== null) {
      $sql .= " AND usuario_id != :id";
    }

    $stmt = $this->pdo->prepare($sql);
    $stmt->bindValue(':usuario', $usuario);

    if ($excluirId !== null) {
      $stmt->bindValue(':id', $excluirId);
    }

    $stmt->execute();
    return $stmt->fetchColumn() > 0;
  }

  // 🔐 Validar código especial
  public function codigoEspecialYaExiste($codigo, $excluirId = null) {
    $sql = "SELECT COUNT(*) FROM usuario WHERE usuario_codigo_especial = :codigo";

    if ($excluirId !== null) {
      $sql .= " AND usuario_id != :id";
    }

    $stmt = $this->pdo->prepare($sql);
    $stmt->bindValue(':codigo', $codigo);

    if ($excluirId !== null) {
      $stmt->bindValue(':id', $excluirId);
    }

    $stmt->execute();
    return $stmt->fetchColumn() > 0;
  }
}
