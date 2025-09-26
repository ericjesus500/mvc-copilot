<?php
/*
  Un middleware puede:

  •	Verificar si hay sesión iniciada.
  •	Comprobar permisos de usuario o rol.
  •	Registrar accesos en bitácora.
  •	Restringir acceso a ciertas rutas.
  •	Filtrar peticiones por IP, token, horario, etc.
*/
namespace App\Middlewares;
use App\Helpers\SesionHelper;
use App\Helpers\AjaxTrait;

class AuthMiddleware {
  use AjaxTrait;

  private static function iniciarSesion() {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }
  }

  private static function redirigirLogin() {
    header('Location: /login');
    exit;
  }

  private static function redirigir403() {
    header('HTTP/1.1 403 Forbidden');
    echo "Acceso no autorizado";
    exit;
  }

  private static function responderAjaxError($mensaje) {
    header('Content-Type: application/json');
    echo json_encode(['error' => $mensaje]);
    exit;
  }

  /*Verificar si hay sesión iniciada.*/
  public static function verificarSesion() {   
    self::iniciarSesion(); // ahora sí tiene uso real
    if (!SesionHelper::haySesion()) {
      self::esAjax()
        ? self::responderAjaxError('Sesión expirada o no iniciada')
        : self::redirigirLogin();
    }
  }

  public static function verificarAcceso($tipo = null, $rol = null) {
    self::verificarSesion();

    if ($tipo !== null && SesionHelper::obtenerTipoUsuario() !== $tipo) {
      self::redirigirLogin();
    }

    if ($rol !== null && SesionHelper::obtenerRolUsuario() !== $rol) {
      self::redirigir403();
    }
  }

  public static function verificarAdmin() {
    $rolActual = SesionHelper::obtenerRolUsuario();
    if ($rolActual !== 'Admin. de Software' || $rolActual !== 'Admin. Activador de Software' ) {
      self::redirigir403();
    }
  }

  public static function verificarEmpleado() {    
    self::verificarAcceso('Empleado', null);
  }

  public static function verificarRol($rolPermitido) {
    self::verificarAcceso(null, $rolPermitido);
  }

  public static function usuarioActivo() {
    self::iniciarSesion();
    return SesionHelper::haySesion();
  }
}