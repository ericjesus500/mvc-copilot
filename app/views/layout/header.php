<?php use App\Helpers\SesionHelper; ?>
<!--HEADER-->
<nav class="navbar navbar-expand-lg bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">GESCWASH</a>    
      <ul class="navbar-nav">
        <?php if (SesionHelper::haySesion()): ?>
        <li class="nav-item">
          <a class="nav-link logout-trigger" href="/logout">Cerrar sesión <i class="ms-2 bi bi-box-arrow-right"></i></a>
        </li>
      <?php else: ?>
        <li class="nav-item">
          <a class="nav-link" href="/login">Iniciar sesión</a>          
        </li>
      <?php endif; ?>
      </ul>
  </div>
</nav>
<script>  
  window.nombreUsuario = <?= json_encode(SesionHelper::nombreCorto() ?? 'usuario') ?>;
  window.rolUsuario = <?= json_encode(SesionHelper::obtenerRolUsuario() ?? 'usuario') ?>;
  //console.log(nombreUsuario); //Para verificar que efectivamente existe
</script>
<!--FIN HEADER-->