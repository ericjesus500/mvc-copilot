<?php
namespace App\Models;
use App\Config\Conexion;

class Usuario {
	
  public function actualizar($data) {
		if (empty($data['usuario_id'])) {
		return false; // ID necesario
		}

		try {
		$pdo = Conexion::getConexion();

		$sql = "UPDATE usuario SET 
			usuario_tipo_identificacion = :tipo_ident,
			usuario_documento           = :documento,
			usuario_nombre_completo     = :nombre,
			usuario_email               = :email,
			usuario_telefono            = :telefono,
			usuario_movil               = :movil,
			usuario_direccion           = :direccion,
			usuario_tipo_id             = :tipo_usuario,
			usuario_rol_id              = :rol,
			usuario_fecha_ingreso       = :fec_ingreso,
			usuario_estado              = :estado
		WHERE usuario_id = :id";

		$stmt = $pdo->prepare($sql);

		return $stmt->execute([
			':tipo_ident'   => $data['tipo_identificacion'],
			':documento'    => $data['documento'],
			':nombre'       => $data['nombre_completo'],
			':email'        => $data['email'],
			':telefono'     => $data['telefono'] ?? null,
			':movil'        => $data['movil'] ?? null,
			':direccion'    => $data['direccion'] ?? null,
			':tipo_usuario' => $data['tipo_usuario'],
			':rol'          => !empty($data['rol_empleado']) ? $data['rol_empleado'] : null,
			':fec_ingreso'  => !empty($data['fec_ingreso']) ? $data['fec_ingreso'] : null,
			':estado'       => isset($data['usuario_estado']) ? (int)$data['usuario_estado'] : 1,
			':id'           => $data['usuario_id']
		]);

		} catch (PDOException $e) {
		// Puedes registrar el error si deseas:
		//file_put_contents('log_errores.txt', $e->getMessage(), FILE_APPEND);
		return false;
		}
	}

}

