<?php
require_once '../../config/conexion.php';
header('Content-Type: application/json');

$pdo = Conexion::getConexion();

// Parámetros enviados por DataTables
$start  = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 10;
$search = isset($_POST['searchTerm']) ? trim($_POST['searchTerm']) : '';

// Consulta base
$sql = "
  FROM usuarios u
  JOIN tipos_usuario tu ON u.usuario_tipo_id = tu.tipo_usuario_id
  LEFT JOIN roles_empleado r ON u.usuario_rol_id = r.rol_id
  WHERE 
    u.usuario_nombre_completo LIKE :filtro OR
    u.usuario_telefono LIKE :filtro OR
    u.usuario_movil LIKE :filtro OR
    tu.nombre_tipo LIKE :filtro OR
    r.nombre_rol LIKE :filtro
";

// Total filtrado
$filtrado = $pdo->prepare("SELECT COUNT(*) $sql");
$filtrado->execute([':filtro' => "%$search%"]);
$recordsFiltered = $filtrado->fetchColumn();

// Total general
$total = $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();

// Datos paginados
$datos = $pdo->prepare("
  SELECT 
    u.usuario_id,
    u.usuario_nombre_completo,
    u.usuario_telefono,
    u.usuario_movil,
    tu.nombre_tipo AS tipo_usuario,
    r.nombre_rol AS rol
  $sql
  ORDER BY u.usuario_id DESC
  LIMIT :start, :length
");

$datos->bindValue(':filtro', "%$search%");
$datos->bindValue(':start', $start, PDO::PARAM_INT);
$datos->bindValue(':length', $length, PDO::PARAM_INT);
$datos->execute();

$usuarios = $datos->fetchAll(PDO::FETCH_ASSOC);

// Respuesta final para DataTables
echo json_encode([
  "draw" => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
  "recordsTotal" => intval($total),
  "recordsFiltered" => intval($recordsFiltered),
  "data" => $usuarios
]);
