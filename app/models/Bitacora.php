<?php
namespace App\Models;
use App\Config\Conexion;
use PDO;

class Bitacora {
  private $pdo;

  public function __construct() {    
    $this->pdo = Conexion::getConexion();
  }

  public function registrarEvento($data) {
    $stmt = $this->pdo->prepare("
      INSERT INTO bitacora_sesiones (
        usuario_id,
        usuario_nombre,
        tipo_usuario,
        ip_acceso,
        navegador,
        evento,        
        fecha_login       
      ) VALUES (
        :usuario_id,
        :usuario_nombre,
        :tipo_usuario,
        :ip_acceso,
        :navegador,
        :evento,        
        NOW()
      )
    ");
    $stmt->execute([
      'usuario_id'     => $data['usuario_id'],
      'usuario_nombre' => $data['usuario_nombre'],
      'tipo_usuario'   => $data['tipo_usuario'],
      'ip_acceso'      => $data['ip_acceso'],
      'navegador'      => $data['navegador'],
      'evento'         => $data['evento']
    ]);

    return $this->pdo->lastInsertId();
  }

  public function cerrarSesion($bitacoraId) {
    $stmt = $this->pdo->prepare("UPDATE bitacora_sesiones SET fecha_logout = NOW() WHERE id = :id");
    $stmt->execute(['id' => $bitacoraId]);
  }

  public function obtenerUltimosAccesos($limite = 10) {
    $stmt = $this->pdo->prepare("
      SELECT usuario_nombre, tipo_usuario, evento, fecha_login, fecha_logout 
      FROM bitacora_sesiones 
      ORDER BY fecha_login DESC 
      LIMIT :limite
    ");
    $stmt->bindValue(':limite', (int)$limite, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
}
