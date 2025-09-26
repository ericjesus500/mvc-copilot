<?php
require_once '../../config/conexion.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

// Validar campos obligatorios
$camposObligatorios = ['tipo_usuario', 'tipo_identificacion', 'documento', 'nombre_completo', ];
foreach ($camposObligatorios as $campo) {
  if (empty($data[$campo])) {
    echo json_encode(['error' => "El campo '$campo' es obligatorio."]);
    exit;
  }
}

try {
  $pdo = Conexion::getConexion();

  $sql = "INSERT INTO usuarios (    
    usuario_tipo_identificacion,
    usuario_documento,
    usuario_nombre_completo,
    usuario_email,
    usuario_telefono,
    usuario_movil,
    usuario_direccion,
    usuario_tipo_id,
    usuario_rol_id,    
    usuario_fecha_ingreso,
    usuario_estado
  ) VALUES (
    :tipo_ident, :documento, :nombre, :email, :telefono, :movil, :direccion, :tipo_usuario, :rol,  :fec_ingreso, :estado
  )";

  $stmt = $pdo->prepare($sql);

  $stmt->execute([    
    ':tipo_ident'   => $data['tipo_identificacion'],
    ':documento'    => $data['documento'],
    ':nombre'       => $data['nombre_completo'],
    ':email'        => $data['email'],
    ':telefono'     => $data['telefono'] ?? null,
    ':movil'        => $data['movil'] ?? null,
    ':direccion'    =>  $data['direccion'],
    ':tipo_usuario' => $data['tipo_usuario'],
    ':rol'          => !empty($data['rol_empleado']) ? $data['rol_empleado'] : null,    
    ':fec_ingreso'  =>  $data['fec_ingreso'],    
    ':estado' => $data['usuario_estado']
  ]);

  echo json_encode(['exito' => true]);

} catch (PDOException $e) {
  echo json_encode(['error' => 'Error al registrar el usuario: ' . $e->getMessage()]);
}
