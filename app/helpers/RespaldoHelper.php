<?php
namespace App\Helpers;
use PDO;

class RespaldoHelper {
  public static function generarRespaldoAdmin($datos, $carpeta = '../storage/') {
    $clave = bin2hex(random_bytes(16)); // 128 bits
    $iv = '1234567891011121';
    $json = json_encode($datos, JSON_UNESCAPED_UNICODE);
    $cifrado = openssl_encrypt($json, 'AES-128-CTR', $clave, 0, $iv);

    // Crear archivos individuales
    $rutaGesc = $carpeta . 'admin_backup.gesc';
    $rutaTxt  = $carpeta . 'admin_backup_clave.txt';
    file_put_contents($rutaGesc, $cifrado);

    $contenidoTxt = "Este archivo contiene tu respaldo cifrado fundacional del administrador.\n";
    $contenidoTxt .= "No lo compartas.\n\n";
    $contenidoTxt .= "Clave de restauración: {$clave}\n";
    $contenidoTxt .= "Archivo: admin_backup.gesc\n";
    $contenidoTxt .= "Fecha de respaldo: " . date('Y-m-d H:i:s') . "\n";
    file_put_contents($rutaTxt, $contenidoTxt);

    // Crear ZIP
    $zipPath = $carpeta . 'admin_respaldo.zip';
    $zip = new ZipArchive();
    if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE)) {
      $zip->addFile($rutaGesc, 'admin_backup.gesc');
      $zip->addFile($rutaTxt, 'admin_backup_clave.txt');
      $zip->close();
    }

    return realpath($zipPath);
  }  
  
  public static function restaurarRespaldo($rutaGesc = '../storage/admin_backup.gesc', $rutaClave = '../storage/admin_backup_clave.txt') {
      // 🔑 Leer la clave desde el archivo TXT
      if (!file_exists($rutaClave)) {
        echo "<pre style='color:red;'>❌ No se encontró el archivo de clave de respaldo.</pre>";
        return false;
      }

      $contenidoClave = file_get_contents($rutaClave);
      preg_match('/Clave de restauración: (.*)/', $contenidoClave, $match);
      $clave = $match[1] ?? null;

      if (!$clave) {
        echo "<pre style='color:red;'>❌ No se pudo extraer la clave desde el archivo .txt</pre>";
        return false;
      }

      // 🔓 Leer el respaldo cifrado
      if (!file_exists($rutaGesc)) {
        echo "<pre style='color:red;'>❌ No se encontró el archivo de respaldo .gesc</pre>";
        return false;
      }

      $cifrado = file_get_contents($rutaGesc);
      $iv = '1234567891011121'; // ← mantiene el mismo IV que al cifrar
      $descifrado = openssl_decrypt($cifrado, 'AES-128-CTR', $clave, 0, $iv);

      return json_decode($descifrado, true); // ← retorna array con los datos originales
    }
    
  public static function ultimosRespaldos($directorio = '../storage/', $cantidad = 5): array {
    $archivos = glob($directorio . '*.zip');
    usort($archivos, function($a, $b) {
      return filemtime($b) - filemtime($a);
    });

    $resultado = [];
    foreach (array_slice($archivos, 0, $cantidad) as $archivo) {
      $resultado[] = [
        'nombre' => basename($archivo),
        'fecha'  => date('Y-m-d H:i:s', filemtime($archivo)),
        'path'   => realpath($archivo)
      ];
    }
    return $resultado;
  }
    
  public static function usuariosActivos(PDO $pdo): array {
    $stmt = $pdo->query("
      SELECT 
        u.usuario_id, 
        u.usuario_nombre_completo AS nombre, 
        u.usuario_email AS correo, 
        tu.tipo_usuario_nombre AS tipo,
        u.usuario_estado
      FROM usuario u
      JOIN tipo_usuario tu ON u.usuario_tipo_id = tu.tipo_usuario_id
      WHERE u.usuario_estado = 1
    ");
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
}
