
<?php
header('Content-Type: application/json');
require_once '../../config/conexion.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['codigo'] ?? null;

if (!$id) {
  echo json_encode(['error' => 'ID no proporcionado.']);
  exit;
}

$conexion = Conexion::getConexion();
$sql = "SELECT * FROM usuarios WHERE usuario_id = :id LIMIT 1";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

echo $usuario
  ? json_encode($usuario)
  : json_encode(['error' => 'Usuario no encontrado.']);

