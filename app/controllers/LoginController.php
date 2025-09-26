<?php
namespace App\Controllers;
use App\Config\Conexion;
use App\Models\Bitacora;
use App\Helpers\CodigoHelper;
use App\Helpers\ValidadorCodigo;
use App\Middlewares\AuthMiddleware;
use PDO;

class LoginController {

  public function login() {
    require_once '../app/views/login/viewLogin.php';
  }

  public function logout() {
    AuthMiddleware::verificarSesion();
    $bitacora = new Bitacora();

    if (isset($_SESSION['auth']['bitacora_id'])) {
      $bitacora->cerrarSesion($_SESSION['auth']['bitacora_id']);
    }

    session_unset();
    session_destroy();
    
    // Borrar cookie si existe
    if (isset($_COOKIE['PHPSESSID'])) {
      setcookie('PHPSESSID', '', time() - 3600, '/');
    }
    
    header('Location: /login');
    exit;
  }

  // ️⃣ Paso 1: Validar código especial (clave)
  public function validarCodigoLogin() {
    header('Content-Type: application/json; charset=utf-8');    
    
    $codigo = $_POST['codigo_especial'] ?? '';
    $validador = new ValidadorCodigo(Conexion::getConexion());
    $usuario = $validador->validarLogin($codigo);

    if ($usuario) {
      session_start();
      $_SESSION['codigo_login'] = $codigo;
      echo json_encode(["success" => true], JSON_UNESCAPED_UNICODE);      
      exit;
    } else {
      echo json_encode(["success" => false, 'mensaje' => 'Código inválido o no registrado'], JSON_UNESCAPED_UNICODE);
      exit;
    }
  }

  // ⃣ Paso 2: Validar contraseña del código
  public function validarPassword() {
    header('Content-Type: application/json');
    session_start();
    
    //PASO PARA PROBAR QUE EXISTE session_cache_expireheader('Content-Type: application/json');
    /*echo json_encode([
      'session_activa' => session_status() === PHP_SESSION_ACTIVE,
      'codigo_login'   => $_SESSION['codigo_login'] ?? '(no seteado)',
      'session_completa' => $_SESSION
    ]);
    exit;*/
    
    $codigo = $_SESSION['codigo_login'] ?? null;
    $clave  = $_POST['password'] ?? '';
    $ip     = $_SERVER['REMOTE_ADDR'] ?? '';
    $nav    = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $bitacora = new Bitacora();

    if (!$codigo) {
      echo json_encode(['success' => false, 'mensaje' => 'No hay código para validar']);
      exit;
    }

    //Buscar usuario normal segú su codigo especial
    $stmtUser = Conexion::getConexion()->prepare("
      SELECT * FROM usuario WHERE usuario_codigo_especial = :codigo
    ");
    $stmtUser->execute(['codigo' => $codigo]);
    $usuario = $stmtUser->fetch(PDO::FETCH_ASSOC);
    $tipoUser = $usuario['usuario_tipo_id'];
    $rolUser = $usuario['usuario_rol_id'];
    
    //Buscar tipo de usuario
    $stmtTipoUser = Conexion::getConexion()->prepare("
      SELECT * FROM tipo_usuario WHERE tipo_usuario_id = :tipoUser
    ");
    $stmtTipoUser->execute(['tipoUser' => $tipoUser]);
    $tipoUsuario = $stmtTipoUser->fetch(PDO::FETCH_ASSOC);
    $tipo = trim($tipoUsuario['tipo_usuario_nombre'] ?? 'desconocido');
    
    //Buscar rol del usuario
    $stmtRolUser = Conexion::getConexion()->prepare("
      SELECT * FROM rol_empleado WHERE rol_id = :rolUser
    ");
    $stmtRolUser->execute(['rolUser' => $rolUser]);
    $rolUsuario = $stmtRolUser->fetch(PDO::FETCH_ASSOC);

    //Crear $_SESSION['auth']
    if ($usuario && password_verify($clave, $usuario['usuario_password'])) {
      $_SESSION['auth'] = [
        'id'     => $usuario['usuario_id'],
        'nombre'=> $usuario['usuario_nombre_completo'],
        'rol'   => $rolUsuario['rol_nombre'],
        'email' => $usuario['usuario_email'],
        'tipo'  => $tipo,
        'codigo'=> $usuario['usuario_codigo_especial'],
        'avatar'=> $usuario['usuario_avatar'] ?? null
      ];

      $_SESSION['auth']['bitacora_id'] = $bitacora->registrarEvento([
        'usuario_id'     => $usuario['usuario_id'],
        'usuario_nombre' => $usuario['usuario_nombre_completo'],
        'tipo_usuario'   => $tipoUsuario['tipo_usuario_nombre'],
        'ip_acceso'      => $ip,
        'navegador'      => $nav,
        'evento'         => 'login'
      ]);

      echo json_encode([
        'success' => true,
        'nombre'  => $usuario['usuario_nombre_completo']
      ]);
      exit;
    }

    // 🛡️ Buscar administrador fundador
    $stmtAdmin = Conexion::getConexion()->prepare("
      SELECT * FROM admin_sistema WHERE admin_codigo_especial = :codigo
    ");
    $stmtAdmin->execute(['codigo' => $codigo]);
    $admin = $stmtAdmin->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($clave, $admin['admin_password'])) {
      $_SESSION['auth'] = [
        'id'     => $admin['admin_id'],
        'nombre'=> $admin['admin_nombre_completo'],
        'rol'   => 'admin',
        'tipo'  => 'administrador_sistema',
        'codigo'=> $admin['admin_codigo_especial'],
        'avatar'=> null
      ];

      $_SESSION['auth']['bitacora_id'] = $bitacora->registrarEvento([
        'usuario_id'     => $admin['admin_id'],
        'usuario_nombre' => $admin['admin_nombre_completo'],
        'tipo_usuario'   => 'administrador',
        'ip_acceso'      => $ip,
        'navegador'      => $nav,
        'evento'         => 'login'
      ]);

      echo json_encode([
        'success' => true,
        'nombre'  => $admin['admin_nombre_completo']
      ]);
      exit;
    }

    // 🚨 Fallo de credenciales
    $bitacora->registrarEvento([
      'usuario_id'     => null,
      'usuario_nombre' => $codigo,
      'tipo_usuario'   => 'desconocido',
      'ip_acceso'      => $ip,
      'navegador'      => $nav,
      'evento'         => 'login'
    ]);

    echo json_encode([
      'success' => false,
      'mensaje' => 'Contraseña incorrecta para el código ingresado'
    ]);
    exit;
  }
}
