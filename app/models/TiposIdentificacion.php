<?php
namespace App\Models;
use App\Config\Conexion;
use PDO;

class TiposIdentificacion {
	public static function listarTipoIdentificacion() {
	$pdo = Conexion::getConexion();
	$sql = "SELECT tipo_ident_id, tipo_ident_nombre FROM tipo_identificacion";
	return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
  }
}