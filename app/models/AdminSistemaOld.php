<?php

require_once '../app/config/conexion.php';

class AdminSistema {
  private $pdo;

  public function __construct() {
    $this->pdo = Conexion::getConexion();
  }

  // ✅ Verifica si existe un usuario y valida la contraseña
  public function autenticar($usuario, $passwordIngresado) {
    $stmt = $this->pdo->prepare("SELECT * FROM admin_sistema WHERE admin_usuario = :usuario");
    $stmt->execute(['usuario' => $usuario]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($passwordIngresado, $admin['admin_password'])) {
      return $admin; // Retorna los datos del admin autenticado
    }

    return false; // Credenciales inválidas
  }

  // ✅ Inserta un nuevo administrador en el sistema
  public function registrar($nombre, $usuario, $passwordPlano, $codigo, $sucursal) {
    $passwordHash = password_hash($passwordPlano, PASSWORD_DEFAULT);

    $stmt = $this->pdo->prepare("
      INSERT INTO admin_sistema (admin_nombre_completo, admin_usuario, admin_password, admin_codigo_especial, admin_sucursal)
      VALUES (:nombre, :usuario, :password, :codigo, :sucursal)
    ");

    return $stmt->execute([
      'nombre'   => $nombre,
      'usuario'  => $usuario,
      'password' => $passwordHash,
      'codigo'   => $codigo,
      'sucursal' => $sucursal
    ]);
  }

  // ✅ Verifica si el nombre de usuario ya existe
  public function usuarioExiste($usuario) {
    $stmt = $this->pdo->prepare("SELECT 1 FROM admin_sistema WHERE admin_usuario = :usuario");
    $stmt->execute(['usuario' => $usuario]);
    return $stmt->fetchColumn() ? true : false;
  }

  // ✅ (Opcional) Listar todos los administradores para la vista administrativa
  public function listarAdmins() {
    $stmt = $this->pdo->query("SELECT admin_id, admin_nombre_completo, admin_usuario, admin_sucursal, fecha_registro FROM admin_sistema");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
}
