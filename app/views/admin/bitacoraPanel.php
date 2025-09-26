<?php
namespace App\Views;
use App\Models\Bitacora;

$bitacora = new Bitacora();
$accesos = $bitacora->obtenerUltimosAccesos(20);
?>

<h4 class="mt-4 mb-3">📊 Últimos accesos al sistema</h4>
<table class="table table-striped table-bordered">
  <thead class="table-dark">
    <tr>
      <th>Usuario</th>
      <th>Tipo</th>
      <th>Evento</th>
      <th>Descripción</th>
      <th>Ingreso</th>
      <th>Salida</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($accesos as $row): ?>
    <tr>
      <td><?= htmlspecialchars($row['usuario_nombre']) ?></td>
      <td><?= ucfirst($row['tipo_usuario']) ?></td>
      <td><?= $row['evento'] ?></td>
      <td><?= $row['descripcion'] ?></td>
      <td><?= $row['fecha_login'] ?></td>
      <td><?= $row['fecha_logout'] ?? '—' ?></td>
    </tr>
    <?php endforeach ?>
  </tbody>
</table>
