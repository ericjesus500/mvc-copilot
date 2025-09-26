<?php
$zipPath = '../storage/admin_respaldo.zip';
$zipDisponible = file_exists($zipPath);
$peso = $zipDisponible ? round(filesize($zipPath) / 1024, 2) : null;
$ubicacion = $zipDisponible ? realpath($zipPath) : null;
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
  }
$nombreAdmin = $_SESSION['auth']['nombre'] ?? 'Administrador';
?>

<!DOCTYPE html>
<html lang="es">
<head>
	<title>Resoaldo Fundacional</title>
	<meta charset="UTF-8">
	<meta name="description" content="">
    <style>
      body {
        background-color: #121212;
        color: #e0e0e0;
        font-family: 'Segoe UI', sans-serif;
        margin: 0;
        padding: 40px;
        text-align: center;
      }

      h2 {
        color: #2196F3;
        margin-top: 20px;
      }

      p {
        font-size: 17px;
        margin-top: 15px;
        color: #cccccc;
      }

      .btn-container {
        margin-top: 30px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 15px;
      }

      a.button, button {
        background-color: #2e86de;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        text-decoration: none;
        width: 280px;
        transition: background-color 0.3s ease;
      }

      a.button:hover, button:hover {
        background-color: #1b4f72;
      }

      .info-box {
        background-color: #1e1e1e;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0,0,0,0.4);
        display: inline-block;
        margin-top: 30px;
      }
      
    </style>
</head>
<body>
  <div style="text-align:center; margin-top:40px;">
    <div class="info-box">
      <img src="/assets/icons/descargar_grande.png" alt="Icono de Descarga" width="110" height="110">
      <h2>Tu Respaldo Fundacional</h2>

      <?php if ($zipDisponible): ?>
        <p>
          ¡Bien hecho, <strong><?= htmlspecialchars($nombreAdmin) ?></strong>!<br>
          El sistema está activado y tu respaldo cifrado ha sido generado correctamente.
        </p>
        <p style="font-size:14px; color:gray;">
          Archivo: <strong>admin_respaldo.zip</strong><br>
          Tamaño: <strong><?= $peso ?> KB</strong><br>
          Ubicación: <code><?= $ubicacion ?></code>
        </p>
        <p style="font-size:18px; color:darkslategray;">
          Este archivo te permite reinstalar el sistema en el futuro sin usar la clave original.<br>
          Contiene los datos cifrados del administrador fundador y la clave de restauración única.
        </p>

        <div class="btn-container">
          <a href="<?= $zipPath ?>" download class="button">📦 Descargar Respaldo ZIP</a>
          <p style="color:#cccccc; font-size:15px;">
            💡 Si deseas enviar el respaldo fundacional por correo, puedes hacerlo desde el panel de configuración del sistema.
          </p>
          <a href="/inicio/viewInicio" class="button">🚀 Ir al Inicio del Sistema</a>
        </div>
      <?php else: ?>
        <p style="color:red;">❌ El respaldo ZIP no está disponible para descarga.</p>
        <p style="color:gray;">💡 Verifica que se haya generado correctamente durante la activación y que el archivo exista en <code>/storage</code>.</p>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>

