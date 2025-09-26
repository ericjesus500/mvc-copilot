<?php
require_once '../vendor/autoload.php'; // Autocarga PSR-4

use App\Core\Router;

// Detectar si es petición AJAX (JSON)
$isAjax = (
	isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
	strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
) || (
	isset($_SERVER['CONTENT_TYPE']) &&
	strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false
);

if ($isAjax) {
	// Solo ejecuta el router y termina
	$router = new Router();
	$router->run(true);
	exit;
}

// Si no es AJAX, carga el layout completo
include '../app/views/layout/head.php';
?>
<div class="container-fluid">
	<main>
		<!-- Aquí se incluye el contenido específico -->
		<?php			
			// Carga dinámica del contenido central
			$router = new Router();
			$router->run();
		?>
	</main>
</div>
<?php include '../app/views/layout/footer.php'; ?>