<?php
  use App\Config\Conexion;
  use App\Helpers\SesionHelper;
  use App\Helpers\LayoutHelper;
  use App\Helpers\SeederHelper;
  use App\Helpers\RespaldoHelper;  
  $respaldos = RespaldoHelper::ultimosRespaldos();
  $pdo = Conexion::getConexion();
?> 
 
<section class="container-fluid py-4">
  <div class="row">
    <!-- Bienvenida -->
    <div class="col-md-12 mb-3">
      <div class="card shadow-sm border-0">
        <div class="card-body d-flex align-items-center justify-content-between">
          <div>
            <h4 class="mb-0">¡Bienvenido, <?= SesionHelper::nombreCorto(); ?>!</h4>
            <small class="text-muted">Rol: <?= $rolUsuario ?> | <?= $emailUsuario ?></small>
          </div>
          <img src="<?= LayoutHelper::avatar(); ?>" alt="Avatar" width="60" class="rounded-circle border" />
        </div>
      </div>
    </div>

    <!-- Resumen del sistema -->
    
    <!--Respaldos recientes-->
    <div class="col-md-4 mb-3">
      <div class="card text-bg-success shadow-sm">
        <div class="card-body">
          <h6>Respaldos recientes</h6>
          <p>
            <?php 
              foreach ($respaldos as $respaldo) {
                echo "<p><i class='bi bi-file-zip-fill'></i> {$respaldo['nombre']} - {$respaldo['fecha']}</p>";
              }
            ?>
          </p>
        </div>
      </div>
    </div>
    
    <!--Estado del Sistema-->
    <div class="col-md-4 mb-3">
      <div class="card text-bg-warning shadow-sm">
        <div class="card-body">
          <h6>Estado del sistema</h6>
          <p>Versión: <?= LayoutHelper::versionSistema(); ?></p>
        </div>
      </div>
    </div>
  </div>
  <!--Usuarios Activos-->
  <div class="row">    
    <div class="col-md-12 mb-3">
      <div class="card text-bg-info shadow-sm">
        <div class="card-body">
          <h6>Usuarios activos</h6>
          <p>
            <?php
              $UsuarioActivos = RespaldoHelper::usuariosActivos($pdo);
              if (count($UsuarioActivos) > 0) {
                echo "<ul class='list-group'>";
                foreach ($UsuarioActivos as $u) {
                  echo "<li class='list-group-item d-flex justify-content-between align-items-center'>";
                  echo "<span><i class='bi bi-person-circle me-2'></i>{$u['nombre']} ({$u['tipo']})</span>";
                  echo "<span class='text-muted'>{$u['correo']}</span>";
                  echo "</li>";
                }
                echo "</ul>";
              } else {
                echo "<p class='text-muted'>No hay usuarios activos registrados.</p>";
              }
            ?>
          </p>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Accesos rápidos -->
  <div class="row">    
    <div class="col-md-12">
      <div class="card shadow-sm border-0">
        <div class="card-body d-flex justify-content-around flex-wrap">
          <a href="/inicio/viewDashboard" class="btn btn-outline-primary mb-2">Ir al Dashboard</a>
          <a href="/respaldo/viewRespaldo" class="btn btn-outline-success mb-2">Nuevo Respaldo</a>
          <a href="/usuarios/viewAdministrarUsuarios" class="btn btn-outline-dark mb-2">Crear Usuario</a>
          <a href="/configuracion/viewParametros" class="btn btn-outline-secondary mb-2">Configuración</a>
        </div>
      </div>
    </div>
  </div>  
</section>
