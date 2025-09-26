<?php
namespace App\Helpers;

class SesionHelper {

  private static function asegurarSesion() {
    if (session_status() === PHP_SESSION_NONE) session_start();
  }

  public static function haySesion(): bool {
    //self::asegurarSesion();
    return isset($_SESSION['auth']);
  }

  public static function obtener(string $clave, $porDefecto = null) {
    self::asegurarSesion();
    return $_SESSION['auth'][$clave] ?? $porDefecto;
  }

  public static function nombreCompleto(): string {
    return self::obtener('nombre', 'Invitado');
  }

  public static function nombreCorto(): string {
    return explode(' ', self::nombreCompleto())[0];
  }

  public static function obtenerTipoUsuario(): string {
    return self::obtener('tipo', 'ninguno');
  }

  public static function obtenerRolUsuario(): ?string {
    return self::obtener('rol');
  }

  public static function obtenerEmailUsuario(): ?string {
    return self::obtener('email');
  }

  //FUNCION DE USO AUXILIAR PARA CONTEXTOS POR DESARROLLAR
  public static function crearDesdeUsuario($idUsuario): bool {
    require_once '../app/config/conexion.php';
    $pdo = Conexion::getConexion();

    $stmt = $pdo->prepare("
      SELECT u.*, r.rol_nombre
      FROM usuario u
      LEFT JOIN rol_empleado r ON u.usuario_rol_id = r.rol_id
      WHERE u.usuario_id = :id
    ");
    $stmt->execute(['id' => $idUsuario]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($u) {
      $_SESSION['auth'] = [
        'id'     => $u['usuario_id'],
        'nombre'=> $u['usuario_nombre_completo'],
        'rol'   => $u['rol_nombre'] ?? 'Empleado',
        'tipo'  => 'usuario',
        'codigo'=> $u['usuario_codigo_especial'],
        'avatar'=> $u['usuario_avatar'] ?? null
      ];
      return true;
    }
    return false;
  }
  
  //FUNCION DE USO AUXILIAR PARA CONTEXTOS POR DESARROLLAR
  public static function crearDesdeAdmin($codigoEspecial): bool {
    require_once '../app/config/conexion.php';
    $pdo = Conexion::getConexion();

    $stmt = $pdo->prepare("
      SELECT * FROM admin_sistema
      WHERE admin_codigo_especial = :codigo
    ");
    $stmt->execute(['codigo' => $codigoEspecial]);
    $a = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($a) {
      $_SESSION['auth'] = [
        'id'     => null,
        'nombre'=> $a['admin_nombre_completo'],
        'rol'   => 'Administrador Fundador',
        'tipo'  => 'admin_sistema',
        'codigo'=> $a['admin_codigo_especial'],
        'avatar'=> null
      ];
      return true;
    }
    return false;
  }
}
