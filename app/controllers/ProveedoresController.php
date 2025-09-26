<?php
require_once '../app/models/Cliente.php';

class ProveedoresController {
  public function buscar() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $data = json_decode(file_get_contents('php://input'), true);
      $codigo = $data['codigo'] ?? '';

      $proveedor = new Proveedor();
      $resultado = $proveedor->buscarPorCodigo($codigo);

      header('Content-Type: application/json');
      echo json_encode($resultado ?: ['error' => 'Proveedor no encontrado']);
    } else {
      include '../app/views/proveedores/buscar.php';
    }
  }

  public function index() {
    include '../app/views/proveedores/index.php';
  }
  
  public function actualizar() {
	  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$data = json_decode(file_get_contents('php://input'), true);

		$proveedor = new Proveedor();
		$ok = $proveedor->actualizar($data);

		header('Content-Type: application/json');
		echo json_encode($ok
		  ? ['success' => 'Proveedor actualizado correctamente.']
		  : ['error' => 'No se pudo actualizar.']);
	  }
	}
}