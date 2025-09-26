<?php
namespace App\Models;
use App\Config\Conexion;
use PDO;

class TiposRol {
	public static function listarTipoRol() {
	$pdo = Conexion::getConexion();
	$sql = "SELECT rol_id, rol_nombre FROM rol_empleado";
	return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
  }
}