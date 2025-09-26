<?php namespace App\Views\Login; ?>
<div class="row">
	<div class="col-md-12">
		<video src="/videos/25572-351374206_medium.mp4" autoplay loop muted></video>
		<section class="login_section">
			<article class="login_container">
				<div class="login_form__container">
					<h1 id="titulo_login" class="title">Iniciar sesión</h1>
					
					<?php session_start(); ?>
					<?php if (isset($_SESSION['login_error'])): ?>
					  <div class="alert alert-danger d-flex align-items-center justify-content-center mt-2" role="alert">
						  <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
						  <div><?= $_SESSION['login_error'] ?></div>
					  </div>
					  <?php unset($_SESSION['login_error']); ?>
					<?php endif; ?>

					<form id="form-loguear-usuario" method="post" action="/login/validarCodigo" autocomplete="off">
						<div class="input">
						<i class="bi bi-credit-card-2-front-fill"></i>
						<input type="text" name="codigo_especial" id="codigo_especial" required>
						<label for="codigo_especial">Código</label>
						</div>
						<!--<button type="submit">Validar código</button>-->
					</form>
					<!-- MODAL: Solicitar contraseña -->
					<div id="modal-password" class="modal modal-sm" style="display: none; height: 100%;">
						<div class="modal-dialog modal-dialog-centered">
							<div class="modal-content border-0 d-flex align-items-center" style="background-color: transparent;">
								<input type="password" name="password" id="login_password" placeholder="Contraseña" required>				
								<button class="margin-auto" type="submit" id="btn-validar-password">Validar password</button>
							</div>
						</div>
					</div>
				</div>
			</article>	
		</section>
	</div>
</div>

<script src="/js/ajax/login.js"></script>
