<?php
require_once '../app/models/Cliente.php';

class ClientesController {
  public function buscar() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $data = json_decode(file_get_contents('php://input'), true);
      $codigo = $data['codigo'] ?? '';

      $cliente = new Cliente();
      $resultado = $cliente->buscarPorCodigo($codigo);

      header('Content-Type: application/json');
      echo json_encode($resultado ?: ['error' => 'Cliente no encontrado']);
    } else {
      include '../app/views/clientes/buscar.php';
    }
  }

  public function index() {
    include '../app/views/clientes/index.php';
  }
  
  public function actualizar() {
	  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$data = json_decode(file_get_contents('php://input'), true);

		$cliente = new Cliente();
		$ok = $cliente->actualizar($data);

		header('Content-Type: application/json');
		echo json_encode($ok
		  ? ['success' => 'Cliente actualizado correctamente.']
		  : ['error' => 'No se pudo actualizar.']);
	  }
	}
}