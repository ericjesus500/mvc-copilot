<?php
namespace App\Models;
class Proveedor  {  
  public function actualizar($data) {
	  $stmt = $this->conn->prepare("
		UPDATE Proveedores
		SET nombre = ?, correo = ?, cargo = ?, telefono = ?
		WHERE id = ?
	  ");
	  $stmt->bind_param("ssssi", $data['nombre'], $data['correo'], $data['cargo'], $data['telefono'], $data['id']);
	  return $stmt->execute();
	}

}