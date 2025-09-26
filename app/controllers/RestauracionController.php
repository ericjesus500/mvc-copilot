<?php
require_once '../app/helpers/RespaldoHelper.php';
require_once '../app/helpers/SesionHelper.php';
require_once '../app/config/conexion.php';

class RestauracionController {
  public function mostrarFormularioRestaurar() {
    require '../app/views/admin/viewRestaurarAdmin.php';
  }

  public function restaurar() {
    $datos = RespaldoHelper::restaurarRespaldo(); // Lee y descifra el archivo .gesc
    if (!$datos) {
      echo "<pre style='color:red;'>❌ No se pudo restaurar los datos. Verifica el archivo o la clave.</pre>";
      return;
    }

    $pdo = Conexion::getConexion();

    // Verifica si ya hay admin registrado
    $stmt = $pdo->query("SELECT COUNT(*) FROM admin_sistema");
    $existe = $stmt->fetchColumn();
    if ($existe > 0) {
      echo "<pre style='color:orange;'>⚠️ Ya existe un administrador registrado. Restauración cancelada.</pre>";
      return;
    }

    try {
      // Insertar en admin_sistema
      $stmt = $pdo->prepare("INSERT INTO admin_sistema (
        admin_nombre_completo, admin_usuario, admin_password,
        admin_codigo_especial, admin_sucursal, fecha_registro
      ) VALUES (
        :nombre, :usuario, :password, :codigo, :sucursal, :fecha
      )");

      $stmt->execute([
        'nombre'   => $datos['nombre'],
        'usuario'  => $datos['usuario'],
        'password' => password_hash('Restaurado123', PASSWORD_DEFAULT), // puedes cambiar lógica
        'codigo'   => $datos['codigo'],
        'sucursal' => $datos['sucursal'],
        'fecha'    => $datos['fecha']
      ]);

      // Iniciar sesión directa
      SesionHelper::crearDesdeAdmin($datos['codigo']);

      echo "<pre style='color:green;'>✅ Restauración completada. Redirigiendo al dashboard...</pre>";
      header('Refresh:2; url=/inicio/viewDashboard');
    } catch (PDOException $e) {
      echo "<pre style='color:red;'>❌ Error al restaurar el administrador: {$e->getMessage()}</pre>";
    }
  }
}
