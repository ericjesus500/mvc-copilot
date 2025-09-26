<?php 
	use App\Middlewares\AuthMiddleware;
	AuthMiddleware::verificarSesion();
?>
<div class="container my-4">
	<h1 class="text-info text-center h3 my-4">Administrar Usuarios</h1>
	<div class="card">
		<div class="card-header bg-primary text-white">
			<h4 class="mb-0 h5">Registrar Nuevo Usuario</h4>
		</div>
		<div class="card-body">
			<form id="form-crear-usuario">
				<input type="hidden" name="usuario_id" />
				<div class="row">
					<!-- Columna izquierda -->
					<div class="col-md-8 border-end">
						<div class="row g-3">
							<div class="col-12 col-md-6 col-lg-4">
								<label class="form-label">Tipo de Usuario</label>
								<select class="form-select" name="tipo_usuario" required>
									<option value="">Seleccione tipo</option>
									<?php foreach ($tiposUsuario as $tipo): ?>
										<option value="<?= $tipo['tipo_usuario_id'] ?>"><?= htmlspecialchars($tipo['tipo_usuario_nombre']) ?></option>
									<?php endforeach; ?>
								</select>								
							</div>
							<div class="col-12 col-md-6 col-lg-4">
								<?= $dataSelectIdentificacion ?>								
							</div>
							<div class="col-12 col-md-auto col-lg-4">
								<label class="form-label">N° Documento</label>
								<input type="text" class="form-control" name="documento" required />
							</div>
							<div class="col-md-12">
								<label class="form-label">Nombre Completo</label>
								<input type="text" class="form-control" name="nombre_completo" required />
							</div>
							<div class="col-md-12">
								<label class="form-label">Dirección:</label>
								<input type="text" class="form-control" name="direccion" />
							</div>
							<div class="col-12 col-md-6 col-lg-6">
								<label class="form-label">Usuario:</label>
								<input type="text" class="form-control" name="usuario" />
							</div>
							<div class="col-12 col-md-6 col-lg-6">
								<?= $dataSelectSucursal; ?>
							</div>							
							<div class="col-sm-12 col-md-12 col-lg-6">
								<label class="form-label">Fecha de Ingreso:</label>
								<input type="date" class="form-control" name="fec_ingreso" />
							</div>
							<div class="col-sm-12 col-md-12 col-lg-6">
								<?= $dataSelectRoles; ?>
							</div>
						</div>
					</div>
					<!-- Columna derecha -->
					<div class="col-md-4">
						<div class="row g-3">
							<div class="col-12">
								<label class="form-label">Email</label>
								<input type="email" class="form-control" name="email" required />
							</div>
							<div class="col-12">
								<label class="form-label">Teléfono:</label>
								<input type="text" class="form-control" name="telefono" />
							</div>
							<div class="col-12">
								<label class="form-label">Móvil:</label>
								<input type="text" class="form-control" name="movil" />
							</div>
							<div class="col-12">
								<label class="form-label">Fecha de Nacimiento:</label>
								<input type="date" class="form-control" name="fec_nacimiento" />
							</div>
							<div class="col-12">
								<label class="form-label" for="usuario_estado">Estado:</label>
								<select class="form-select" name="usuario_estado" id="usuario_estado" required>
									<option value="1">Activo</option>
									<option value="0">De baja</option>
								</select>
							</div>
							<div class="col-12">								
								<input type="hidden" class="form-control" name="password" />
							</div>
							<div class="col-12">								
								<input type="hidden" class="form-control" name="codigo_especial" />
							</div>
						</div>
					</div>
				</div>
				<div class="mt-4">
					<button type="submit" class="btn btn-primary">Registrar Usuario</button>
				</div>
			</form>
		</div>
	</div>
	<div class="mt-4">
		<h5>Usuarios Registrados</h5>
		<div class="table-responsive">
			<table id="tbuser" class="table table-bordered table-striped display nowrap">
				<thead class="table-dark">
					<tr>
					  <th>ID</th>
					  <th>Nombre</th>
					  <th>Código especial</th>
					  <th>Usuario</th>
					  <th>Password</th>
					  <th>Móvil</th>
					  <th>Tipo</th>
					  <th>Rol</th>
					  <th>Eliminar</th>
					</tr>
				</thead>
				<tbody id="tabla-usuarios"></tbody>
			</table>
		</div>
	</div>
</div>
<script src="/js/ajax/usuarios.js"></script>
<script>	
  $(document).ready(function() {
	 $('#tbuser').DataTable({
		language: {
			url: '/js/es-ES.json',
		},
	 });
  });
</script>