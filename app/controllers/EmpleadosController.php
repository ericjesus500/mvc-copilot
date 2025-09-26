<?php
require_once '../app/models/Empleado.php';

class EmpleadosController {
  public function buscar() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $data = json_decode(file_get_contents('php://input'), true);
      $codigo = $data['codigo'] ?? '';

      $empleado = new Empleado();
      $resultado = $empleado->buscarPorCodigo($codigo);

      header('Content-Type: application/json');
      echo json_encode($resultado ?: ['error' => 'Empleado no encontrado']);
    } else {
      include '../app/views/empleados/buscar.php';
    }
  }

  public function index() {
    include '../app/views/empleados/index.php';
  }
  
  public function actualizar() {
	  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$data = json_decode(file_get_contents('php://input'), true);

		$empleado = new Empleado();
		$ok = $empleado->actualizar($data);

		header('Content-Type: application/json');
		echo json_encode($ok
		  ? ['success' => 'Empleado actualizado correctamente.']
		  : ['error' => 'No se pudo actualizar.']);
	  }
	}
}
