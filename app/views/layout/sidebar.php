<?php 
	use App\Helpers\SesionHelper;
	use App\Helpers\LayoutHelper;
	$haySesion = SesionHelper::haySesion();	
	if($haySesion):	
		$rolUsuario = SesionHelper::obtenerRolUsuario();
		$emailUsuario = SesionHelper::obtenerEmailUsuario();
?>
<div class="card bg-primary text-white rounded-3 shadow-sm mb-3 border-0">
  <div class="card-body d-flex align-items-center py-3 px-3">
    <img src="<?= LayoutHelper::avatar(); ?>" alt="Avatar" width="50" height="50"
         class="rounded-circle border border-white me-3" />
    <div class="text-center">
	  <h6 class="mb-0 text-white-50">¡Bienvenido!</h6>
      <h6 class="mb-0"><?= SesionHelper::nombreCorto(); ?></h6>
      <small class="text-white-50"><?= $rolUsuario ?></small>
	  <small class="text-white-50"><?= $emailUsuario ?></small>
    </div>
  </div>
</div>
<?php else:	
	header('Location: /login');
	exit;	
  endif;
?>

<ul class="menu">
	<!-- Home -->	
	<li>
		<button type="button" class="toggle">			
			<span class="d-flex align-items-center">
				<span class="icon"><i class="bi bi-house-door me-2"></i></span>
				<span class="label">Home</span>
			</span>
			<i class="bi bi-chevron-right arrow"></i>
		</button>
		<ul class="submenu">
			<li class="item-submenu"><a href="/inicio/viewInicio"><i class="bi bi-map me-2"></i>Inicio</a></li>
			<li class="item-submenu"><a href="/inicio/viewDashboard"><i class="bi bi-speedometer me-2"></i>Dashboard</a></li>
		</ul>
	</li>
	<!-- Configuración -->
	<li>
		<button type="button" class="toggle">			
			<span class="d-flex align-items-center">
				<span class="icon"><i class="bi bi-gear me-2"></i></span>
				<span class="label">Configuración</span>
			</span>
			<i class="bi bi-chevron-right arrow"></i>
		</button>
		<ul class="submenu">
			<li class="item-submenu"><a href="/usuarios/viewAdministrarUsuarios"><i class="bi bi-person-badge-fill me-2"></i>Usuarios</a></li>
			<li class="item-submenu"><a href="/empleados/viewAdministrarEmpleados"><i class="bi bi-person-workspace me-2"></i>Empleados</a></li>
			<li class="item-submenu"><a href="/clientes/viewAdministrarClientes"><i class="bi bi-person-bounding-box me-2"></i>Clientes</a></li>
			<li class="item-submenu"><a href="/proveedores/viewAdministrarProveedores"><i class="bi bi-people-fill me-2"></i>Proveedores</a></li>
			<!--<li><a href="?controller=identificacion&action=viewAdministrarIdentificaciones">Administrar Doc Identificación</a></li>
			<li><a href="?controller=roles&action=viewAdministrarRoles">Administrar Roles</a></li>
			<li><a href="?controller=tipousuario&action=viewAdministrarTipousuario">Administrar Tipo de usuario</a></li> -->
		</ul>
	</li>
	<!-- Productos -->
	<li>
		<button type="button" class="toggle">
			<span class="d-flex align-items-center">
				<span class="icon"><i class="bi bi-safe2 me-2"></i></span>
				<span class="label">Productos</span>
			</span>
			<i class="bi bi-chevron-right arrow"></i>
		</button>
		<ul class="submenu">
			<li><a href="/productos/viewAdministrarProductos">1. Administrar Productos</a></li>
		</ul>
	</li>
	<!-- Compras -->
	<li>
		<button type="button" class="toggle">
			<span class="d-flex align-items-center">
				<span class="icon"><i class="bi bi-cart3 me-2"></i></span>
				<span class="label">Compras</span>
			</span>
			<i class="bi bi-chevron-right arrow"></i>
		</button>
		<ul class="submenu">
			<li><a href="/compras/viewAdministrarCompras">1. Administrar Compras</a></li>			
		</ul>
	</li>
	<!-- Ventas -->
	<li>
		<button type="button" class="toggle">
			<span class="label">
				<span class="icon"><i class="bi bi-credit-card-2-back me-2"></i></span>
				<span class="label">Ventas</span>
			</span>
			<i class="bi bi-chevron-right arrow"></i>
		</button>
		<ul class="submenu">
			<li><a href="/ventas/viewAdministrarVentas">1. Administrar Ventas</a></li>
		</ul>
	</li>
</ul>
