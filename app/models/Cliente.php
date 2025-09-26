<?php
namespace App\Models;
require_once __DIR__ . '/../config/conexion.php';

class Cliente {
  public function buscarPorCodigo($codigo) {
    $stmt = $this->conn->prepare("SELECT * FROM Clientes WHERE codigo = ?");
    $stmt->bind_param("s", $codigo);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
  }
  
  public function actualizar($data) {
	  $stmt = $this->conn->prepare("
		UPDATE Clientes
		SET nombre = ?, correo = ?, cargo = ?, telefono = ?
		WHERE id = ?
	  ");
	  $stmt->bind_param("ssssi", $data['nombre'], $data['correo'], $data['cargo'], $data['telefono'], $data['id']);
	  return $stmt->execute();
	}

}