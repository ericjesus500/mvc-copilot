<?php
require_once '../../config/conexion.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

// Validación básica
if (!isset($data['id']) || !is_numeric($data['id'])) {
  echo json_encode(['error' => 'ID inválido.']);
  exit;
}

$id = (int) $data['id'];

try {
  $pdo = Conexion::getConexion();

  // Verificar existencia
  $check = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE usuario_id = :id");
  $check->execute([':id' => $id]);

  if ($check->fetchColumn() == 0) {
    echo json_encode(['error' => 'El usuario no existe.']);
    exit;
  }

  // Eliminar
  $stmt = $pdo->prepare("DELETE FROM usuarios WHERE usuario_id = :id");
  $stmt->execute([':id' => $id]);

  echo json_encode(['exito' => true]);

} catch (PDOException $e) {
  echo json_encode(['error' => 'Error al eliminar el usuario: ' . $e->getMessage()]);
}
