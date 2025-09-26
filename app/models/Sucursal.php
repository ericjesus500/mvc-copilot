<?php
namespace App\Models;
use App\Config\Conexion;
use PDO;

class Sucursal {
	public static function listarSucursales() {
	$pdo = Conexion::getConexion();
	$sql = "SELECT sucursal_id, sucursal_nombre, sucursal_direccion FROM sucursal";
	return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
  }
}