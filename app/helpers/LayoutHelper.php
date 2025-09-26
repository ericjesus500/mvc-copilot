<?php
namespace App\Helpers;
use App\Helpers\SesionHelper;

class LayoutHelper {

  public static function nombreCompleto(): string {
    return SesionHelper::nombreCompleto();
  }  

  public static function avatar(): string {
    $personalizado = SesionHelper::obtener('avatar');
    if ($personalizado && file_exists($personalizado)) {
      return $personalizado;
    }

    // Avatares por defecto según tipo
    switch (SesionHelper::obtenerTipoUsuario()) {
      case 'empleado':
        return '/img/avatar-admin.png';
      case 'usuario':
        return '/img/avatar-usuario.png';
      default:
        return '/img/avatar-default.png';
    }
  }

  public static function sucursal(): string {
    return SesionHelper::obtener('sucursal', 'Sin asignar');
  }
  
  public static function versionSistema(): string {
    return 'v1.0.0'; // ← Podés leerlo desde un archivo o constante si querés hacerlo dinámico
  }

  //FUNCION PARA EL FUTURO CUANDO HAYAN DISTINTAS VERSIONES
  /*public static function versionSistema(): string {
    $ruta = __DIR__ . '/../../config/version.txt';
    return file_exists($ruta) ? trim(file_get_contents($ruta)) : 'v1.0.0';
  }*/


}
