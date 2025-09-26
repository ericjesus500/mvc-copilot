<?php namespace App\Views\Login; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro del Administrador del Sistema</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #283e51, #485563);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', sans-serif;
    }

    .card {
      width: 100%;
      max-width: 520px;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 0 28px rgba(0,0,0,0.25);
    }

    .card-title {
      color: #f8f9fa;
      font-weight: bold;
      text-align: center;
      margin-bottom: 1rem;
    }

    .form-control:focus {
      border-color: #198754;
      box-shadow: 0 0 0 0.2rem rgba(25,135,84,.25);
    }

    label {
      font-weight: 500;
    }

    .btn-registrar {
      background-color: #198754;
      border: none;
    }

    .btn-registrar:hover {
      background-color: #146c43;
    }

    .info-label {
      color: #f8f9fa;
      font-size: 0.95rem;
      margin-bottom: 1rem;
      text-align: center;
    }
  </style>
</head>
<body>

  <div class="card bg-dark text-light">
    <h4 class="card-title">🛡️ Registro de Administrador del Sistema</h4>

    <div class="info-label">
      Activando instancia para: <strong><?= htmlspecialchars($_SESSION['licencia_info']['admin_sucursal'] ?? 'Sucursal no definida') ?></strong>
    </div>

    <form action="/activar/registrarAdmin" method="POST" autocomplete="off">
      <div class="mb-3">
        <label for="nombre" class="form-label">Nombre completo</label>
        <input type="text" name="nombre" id="nombre" class="form-control" required placeholder="Ej: Juan Pérez">
      </div>

      <div class="mb-3">
        <label for="usuario" class="form-label">Nombre de usuario</label>
        <input type="text" name="usuario" id="usuario" class="form-control" required placeholder="Ej: jperez">
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Contraseña</label>
        <input type="password" name="password" id="password" class="form-control" required placeholder="********">
      </div>
      
      <div class="mb-3">
        <label for="sucursal" class="form-label">Sucursal</label>
        <input type="text" name="sucursal" id="sucursal" class="form-control" required placeholder="Ej: LIMA">
      </div>

      <button type="submit" class="btn btn-registrar w-100 mt-2">Registrar Administrador</button>
    </form>

    <p class="mt-3 small text-center text-muted">
      Esta acción iniciará la instancia GESCWASH para esta sucursal.
    </p>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
