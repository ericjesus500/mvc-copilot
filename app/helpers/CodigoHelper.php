<?php
namespace App\Helpers;

class CodigoHelper {
  public static function generarCodigoEspecial($nombreCompleto, $sucursal) {
    // Extraer iniciales del nombre completo
    $iniciales = '';
    $partes = explode(' ', trim($nombreCompleto));
    foreach ($partes as $p) {
      $iniciales .= strtoupper(substr($p, 0, 1));
    }

    // Convertir sucursal a código corto
    $codigoSucursal = strtoupper(substr(preg_replace('/\s+/', '', $sucursal), 0, 3));

    // Fecha actual en formato YYMMDD
    $fecha = date('ymd');

    // Generar número aleatorio para evitar colisiones
    $rand = rand(10, 99);

    return "{$iniciales}-{$codigoSucursal}-{$fecha}{$rand}";
  }
  
  public static function renderFirmaUsuario($nombreCompleto, $codigoEspecial) {
    $iniciales = '';
    $partes = explode(' ', trim($nombreCompleto));
    foreach ($partes as $p) {
      $iniciales .= strtoupper(substr($p, 0, 1));
    }

    return "👤 {$nombreCompleto} — Código: {$codigoEspecial}";
  }

}
