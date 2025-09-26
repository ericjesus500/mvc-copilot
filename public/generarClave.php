<?php
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	  $clave_original = trim($_POST['clave_original']);
	  $sucursal       = trim($_POST['sucursal'] ?? '');
	  $emitida_por    = trim($_POST['emitida_por'] ?? 'Script Generador');
	  $observaciones  = trim($_POST['observaciones'] ?? '');

	  if ($clave_original) {
		$clave_hash = password_hash($clave_original, PASSWORD_DEFAULT);

		// Generación del SQL real para insertar
		$sql = "
		  INSERT INTO claves_licencia 
			(clave_activacion, clave_estado, clave_sucursal, clave_emitida_por, clave_observaciones) 
		  VALUES 
			('$clave_hash', 'pendiente', '$sucursal', '$emitida_por', '$observaciones');
		";
	  }
	}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Generar Clave Activadora</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
  <div class="container">
    <div class="card mx-auto shadow-sm" style="max-width: 680px;">
      <div class="card-body">
        <h4 class="text-center mb-3">🔐 Generador de Claves</h4>
        <form method="POST">
          <div class="mb-3">
            <label for="clave_original" class="form-label">Clave Legible</label>
            <input type="text" name="clave_original" id="clave_original" class="form-control" required placeholder="Ej: GESCWASH-123ABC">
          </div>

          <div class="mb-3">
            <label for="sucursal" class="form-label">Sucursal</label>
            <input type="text" name="sucursal" id="sucursal" class="form-control" placeholder="Ej: Sucursal Lima Este">
          </div>

          <div class="mb-3">
            <label for="emitida_por" class="form-label">Emitida por</label>
            <input type="text" name="emitida_por" id="emitida_por" class="form-control" placeholder="Ej: Admin Central">
          </div>

          <div class="mb-3">
            <label for="observaciones" class="form-label">Observaciones</label>
            <textarea name="observaciones" id="observaciones" class="form-control" rows="2" placeholder="Comentarios, serie, equipo, etc."></textarea>
          </div>

          <button class="btn btn-primary w-100">Generar</button>
        </form>

        <?php if (isset($clave_hash)): ?>
          <hr>
          <h6>🔑 Clave Hash:</h6>
          <pre><?= $clave_hash ?></pre>

          <h6>📄 SQL generado:</h6>
          <pre><?= htmlentities($sql) ?></pre>
        <?php endif; ?>
      </div>
    </div>
  </div>
</body>
</html>
