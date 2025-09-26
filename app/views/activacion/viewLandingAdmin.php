<?php 
  use App\Helpers\RenderSelect; 
  $dataSelectIdentificacion = RenderSelect::renderSelectTipoIdentificacionOscuro();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Activación del Administrador Fundador</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root {
      --bg-color: #121212;
      --text-color: #e0e0e0;
      --accent-color: #2196F3;
      --valid-color: #4CAF50;
      --invalid-color: #F44336;
    }

    body {
      background-color: var(--bg-color);
      color: var(--text-color);
      font-family: "Roboto", sans-serif;
      margin: 0;
      padding: 40px;
    }

    .landing-container {
      max-width: 960px;
      margin: auto;
      padding: 20px;
      background-color: #1e1e1e;
      border-radius: 12px;
      box-shadow: 0 0 30px rgba(0,0,0,0.6);
    }

    h2 {
      text-align: center;
      color: var(--accent-color);
      margin-bottom: 30px;
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 30px;
    }

    .input-group {
      position: relative;
      margin-top: 20px;
    }

    .input-group input,
    .input-group select {
      width: 100%;
      font-size: 16px;
      padding: 12px 10px 12px 5px;
      border: none;
      border-bottom: 2px solid #555;
      background: transparent;
      color: var(--text-color);
      transition: border-color 0.3s ease;
    }

    .input-group input:focus,
    .input-group select:focus {
      border-bottom: 2px solid var(--accent-color);
      outline: none;
    }

    .input-group label {
      position: absolute;
      top: 12px;
      left: 5px;
      color: #aaa;
      font-size: 16px;
      pointer-events: none;
      transition: 0.3s ease;
    }

    .input-group input:focus ~ label,
    .input-group input:not(:placeholder-shown) ~ label,
    .input-group select:focus ~ label,
    .input-group select:not([value=""]) ~ label {
      top: -14px;
      font-size: 12px;
      color: var(--accent-color);
    }

    .input-group.valid input,
    .input-group.valid select {
      border-bottom: 2px solid var(--valid-color);
    }

    .input-group.invalid input,
    .input-group.invalid select {
      border-bottom: 2px solid var(--invalid-color);
    }

    .checkmark {
      position: absolute;
      right: 10px;
      top: 14px;
      font-size: 18px;
      color: var(--valid-color);
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .input-group.valid .checkmark {
      opacity: 1;
    }
    
    /* ⚙️ Estilo para las opciones del select en modo oscuro */
	select.material-input {
	  background-color: transparent;
	  color: var(--text-color);
	  border: none;
	  border-bottom: 2px solid #555;
	  appearance: none;
	}

	select.material-input option {
	  background-color: #1e1e1e;
	  color: #e0e0e0;
	  padding: 10px;
	}

    button {
      grid-column: span 2;
      margin-top: 40px;
      padding: 14px;
      font-size: 16px;
      background-color: var(--accent-color);
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #1976D2;
    }

    @media (max-width: 768px) {
      .form-grid {
        grid-template-columns: 1fr;
      }

      button {
        grid-column: span 1;
      }
    }
  </style>
</head>
<body>

<div class="landing-container">
  <h2>Registro del Administrador Fundador</h2>

  <form class="form-grid" id="adminForm" method="POST" action="/activar/registrarAdmin">

    <?php
      // Primero renderizamos el campo SELECT dinámico
      echo $dataSelectIdentificacion;
      
      // Luego los demás campos      
      $campos = [
        ['name' => 'admin_valor_ident', 'label' => 'Número de documento', 'type' => 'text'],
        ['name' => 'admin_nombre_completo', 'label' => 'Nombre completo', 'type' => 'text'],
        ['name' => 'admin_fec_nacimiento', 'label' => 'Fecha de Nacimiento', 'type' => 'date'],
        ['name' => 'admin_usuario', 'label' => 'Usuario', 'type' => 'text'],
        ['name' => 'admin_password', 'label' => 'Contraseña', 'type' => 'password'],
        ['name' => 'admin_email', 'label' => 'Email', 'type' => 'email'],
        ['name' => 'admin_telefono', 'label' => 'Teléfono fijo', 'type' => 'text'],
        ['name' => 'admin_movil', 'label' => 'Número móvil', 'type' => 'text'],
        ['name' => 'admin_sucursal', 'label' => 'Sucursal', 'type' => 'text']
      ];

      foreach ($campos as $campo):
    ?>
      <div class="input-group">
        <input type="<?= $campo['type'] ?>" name="<?= $campo['name'] ?>" required placeholder=" " />
        <label><?= $campo['label'] ?></label>
        <span class="checkmark">✔</span>
      </div>
    <?php endforeach; ?>

    <button type="submit">Activar Sistema</button>
  </form>
</div>

<script>
  const form = document.getElementById('adminForm');
  const inputs = form.querySelectorAll('input, select');

  inputs.forEach(input => {
    const group = input.closest('.input-group');
    const saved = localStorage.getItem(input.name);
    if (saved) input.value = saved;

    const validate = () => {
      localStorage.setItem(input.name, input.value);
      if (input.checkValidity() || input.value !== '') {
        group.classList.add('valid');
        group.classList.remove('invalid');
      } else {
        group.classList.remove('valid');
        group.classList.add('invalid');
      }
    };

    input.addEventListener('input', validate);
    input.addEventListener('change', validate);
  });
</script>

</body>
</html>
