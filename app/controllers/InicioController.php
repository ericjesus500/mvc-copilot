<?php
namespace App\Controllers;
use App\Middlewares\AuthMiddleware;

class InicioController {
    
  /** Muestra Página de inicio **/
  public function viewInicio(): void {
    AuthMiddleware::verificarSesion();
    $this->bloquearCache();
    $this->renderView('../app/views/inicio/viewInicio.php');
  }

  /** Muestra el dashboard principal **/
  public function viewDashboard(): void {
    AuthMiddleware::verificarSesion();
    $this->bloquearCache();
    $this->renderView('../app/views/dashboard/viewDashboard.php');
  }

  /** Bloquea el caché del navegador **/
  private function bloquearCache(): void {
    header("Cache-Control: no-store, no-cache, must-revalidate");
    header("Pragma: no-cache");
    header("Expires: 0");
  }

  /** Renderiza la vista dentro del layoutSistema **/
  private function renderView(string $contenido): void {
    include '../app/views/layout/layoutSistema.php';
  }

  // 🔜 Puedes seguir agregando más métodos protegidos, como viewPerfil(), viewEstadisticas(), etc.
}
