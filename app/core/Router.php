<?php
namespace App\Core;

class Router {
  public function run($isAjax = false) {
    try {
      $url = $_GET['url'] ?? '';
      $url = trim($url, '/');

      $aliasMap = [
        'activarSistema' => ['controller' => 'ActivacionController', 'action' => 'activarSistema'],
        'activar/validarClave' => ['controller' => 'ActivacionController', 'action' => 'validarClave'],
        'activar/ingresarClave' => ['controller' => 'ActivacionController', 'action' => 'ingresarClave'],
        'activar/registrarAdmin' => ['controller' => 'ActivacionController', 'action' => 'registrarAdmin'],
        'login' => ['controller' => 'LoginController', 'action' => 'login'],
        'logout' => ['controller' => 'LoginController', 'action' => 'logout'],      
        'home' => ['controller' => 'InicioController', 'action' => 'home'],
        'validarCodigoLogin' => ['controller' => 'LoginController', 'action' => 'validarCodigoLogin'],
        'validarPassword' => ['controller' => 'LoginController', 'action' => 'validarPassword'],
        'verificarDato' => ['controller' => 'LoginController', 'action' => 'verificarDato'],
        'viewDashboard' => ['controller' => 'InicioController', 'action' => 'viewDashboard'],
        'listarUsuarios' => ['controller' => 'UsuariosController', 'action' => 'listarUsuarios'],
        'crearUsuario' => ['controller' => 'UsuariosController', 'action' => 'crearUsuario'],
        'buscarUsuario' => ['controller' => 'UsuariosController', 'action' => 'buscarUsuario'],
        'actualizarUsuario' => ['controller' => 'UsuariosController', 'action' => 'actualizarUsuario'],
        'mostrarFormularioRestaurar' => ['controller' => 'RestauracionController', 'action' => 'mostrarFormularioRestaurar'],
        'respaldo/descargarRespaldo' => ['controller' => 'RespaldoController', 'action' => 'descargarRespaldo'],
        'respaldo/enviarEmail' => ['controller' => 'RespaldoController', 'action' =>'enviarEmail'],
        'verTiposDocumentos' => ['controller' => 'PruebasController', 'action' => 'verTiposDocumentos'],        
        'inicio/viewHome' => ['controller'=> 'InicioController', 'action' => 'viewHome'],
        'mantenimiento/inspector-global' => ['controller' => 'InspectorController', 'action' => 'mostrar'],
        'mantenimiento/inspector-global/regenerar' => ['controller' => 'InspectorController', 'action' => 'regenerar'],
        'verFormularioPrueba' => ['controller' => 'PruebasController', 'action' => 'verFormularioPrueba'],
        'pruebaSaludar' => ['controller' => 'TestController' , 'action' => 'pruebaSaludar']

        // Aquí puedes agregar más alias
      ];
      
      if (isset($aliasMap[$url])) {
        $controllerName = $aliasMap[$url]['controller'];
        $actionName     = $aliasMap[$url]['action'];
      } else {
        $segments = explode('/', $url);
        $controllerName = !empty($segments[0]) ? ucfirst($segments[0]) . 'Controller' : 'LoginController';
        $actionName     = $segments[1] ?? 'login';
      }

      $controllerClass = "App\\Controllers\\{$controllerName}";

      if (!class_exists($controllerClass)) {
        self::respondWithError("Controlador '{$controllerName}' no encontrado.", $isAjax);
        return;        
      }

      $controller = new $controllerClass();

      if (!method_exists($controller, $actionName)) {        
        self::respondWithError("Método '{$actionName}' no encontrado en {$controllerName}.", $isAjax);
        return;
      }

      // 🎯 Diferenciación AJAX vs estándar
      if ($isAjax && method_exists($controller, 'handleAjax')) {
        $controller->handleAjax($actionName);
      } else {
        $controller->$actionName();
      }
    } catch(\Throwable $e) {
      if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['error' => $e->getMessage()]);
      } else {
        echo "⚠️ Error: " . $e->getMessage();
      }
    }    
  }
  
  private static function respondWithError(string $message, bool $isAjax): void {
    if ($isAjax) {
      header('Content-Type: application/json');
      echo json_encode(['error' => $message]);
    } else {
      echo "❌ {$message}";
    }
  }
}
