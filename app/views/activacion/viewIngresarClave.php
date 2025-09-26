<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Activar instancia GESCWASH</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">-->
  <style>
    body {
      background: linear-gradient(to right, #3a6186, #89253e);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', sans-serif;
    }

    .card {
      width: 100%;
      max-width: 420px;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 0 24px rgba(0,0,0,0.2);
    }

    .card-title {
      color: #89253e;
      font-weight: bold;
      text-align: center;
    }

    .form-control:focus {
      border-color: #89253e;
      box-shadow: 0 0 0 0.2rem rgba(137, 37, 62, 0.25);
    }

    .btn-activar {
      background-color: #89253e;
      border: none;
      color: white;
    }

    .btn-activar:hover {
      background-color: #6f1c30;
    }
  </style>
</head>
<body>

  <div class="card bg-light">
    <h4 class="card-title mb-4">🔐 Activar instancia GESCWASH</h4>

    <?php if (isset($error)): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form action="/activar/validarClave" method="POST" autocomplete="off">
      <div class="mb-3">
        <label for="clave_activacion" class="form-label">Clave de Activación</label>
        <input type="text" name="clave_activacion" id="clave_activacion" class="form-control" required placeholder="Ej: GESCWASH-ABC123">
      </div>

      <button type="submit" class="btn btn-activar w-100">Validar Clave</button>
    </form>

    <p class="mt-3 small text-center text-muted">
      Esta clave fue entregada con tu copia de instalación. Contacta soporte si necesitas ayuda.
    </p>
  </div>

  <!-- Bootstrap JS (opcional si ya tienes uno general en layout) -->
  <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>-->

</body>
</html>
