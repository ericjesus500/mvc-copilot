<?php
header('Content-Type: application/json');
try{
  require_once '../../config/conexion.php';
  $pdo = Conexion::getConexion();

  $sql = "
    SELECT u.usuario_id, u.usuario_nombre_completo, u.usuario_telefono, u.usuario_movil,
           tu.tipo_usuario_nombre AS tipo_usuario, r.rol_nombre AS rol
    FROM usuarios u
    JOIN tipos_usuario tu ON u.usuario_tipo_id = tu.tipo_usuario_id
    LEFT JOIN roles_empleado r ON u.usuario_rol_id = r.rol_id
    ORDER BY u.usuario_id DESC
  ";

  $usuarios = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
  echo json_encode($usuarios);
} catch (Exception $e){
    echo json_encode(['error' => true, 'mensaje' => $e->getMessage()]);
}

