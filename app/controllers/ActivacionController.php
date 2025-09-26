<?php
namespace App\Controllers;
session_start();
use App\Config\Conexion;
use App\Models\Licencia;
use App\Helpers\CodigoHelper;
use App\Helpers\SeederHelper;
use App\Helpers\RespaldoHelper;
use PDO;

class ActivacionController {
  
  public function activarSistema() {
	$pdo = Conexion::getConexion();

	$stmt = $pdo->query("SELECT COUNT(*) as total FROM admin_sistema");
	$resultado = $stmt->fetch(PDO::FETCH_ASSOC);

	if ($resultado && $resultado['total'] > 0) {
		// Ya hay admins → redirigir al login
		header('Location: /login');
		exit;
	}

	// No hay admins, mostrar vista para ingresar clave
	$this->ingresarClave();
  }

  // Muestra formulario para ingresar clave de activación
  public function ingresarClave() {
    require_once '../app/views/activacion/viewIngresarClave.php';
  }

  // Procesa la clave de activación y muestra el registro si es válida
  public function validarClave() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {      
      $clave = trim($_POST['clave_activacion'] ?? '');
      $licencia = new Licencia();
      $datosClave = $licencia->validarClave($clave);

      if ($datosClave) {
        // Clave válida, mostrar formulario de registro del admin
        $_SESSION['clave_activacion_valida'] = $clave;
        $_SESSION['licencia_info'] = $datosClave; // Opcional para mostrar info en vista        
        require_once '../app/views/activacion/viewLandingAdmin.php';
      } else {
        $error = "Clave inválida o ya utilizada.";
        require_once '../app/views/activacion/viewIngresarClave.php';
      }
    } else {
      header('Location: /activar/ingresarClave');
      exit;
    }
  }

  // Registra al administrador usando la clave ya validada
  public function registrarAdmin() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      if (!isset($_SESSION['clave_activacion_valida'])) {
        header('Location: activar/ingresarClave');
        exit;
      }

      $pdo = Conexion::getConexion();
      
      // ✅ Semillas necesarias para tablas base
      SeederHelper::poblarSiNecesario($pdo);
      
      //Datos del Formulario viewLandingAdmin
      $nombre   = trim($_POST['admin_nombre_completo']);
      $usuario  = trim($_POST['admin_usuario']);      
      $password = password_hash($_POST['admin_password'], PASSWORD_DEFAULT);
      $valorIdent = trim($_POST['admin_valor_ident']);
      $email      = trim($_POST['admin_email'] ?? null);
      $telefono   = trim($_POST['admin_telefono'] ?? '');
      $movil      = trim($_POST['admin_movil'] ?? '');
      $tipoId     = $_POST['tipo_ident_id'] ?? null;
      $fecNacimiento = $_POST['admin_fec_nacimiento'] ?? null;
      $sucursal = $_SESSION['licencia_info']['sucursal'] ?? trim($_POST['admin_sucursal']);
      
      // OBTENER nombre del tipo desde BD
      $stmtTipo = $pdo->prepare("SELECT tipo_ident_nombre FROM tipo_identificacion WHERE tipo_ident_id = :id");
      $stmtTipo->execute(['id' => $tipoId]);
      $tipoNombre = $stmtTipo->fetchColumn();
      
      //Verifica y regenera para que el código especial sea único
      do {
        $codigo = CodigoHelper::generarCodigoEspecial($nombre, $sucursal);

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuario WHERE usuario_codigo_especial = :codigo");
        $stmt->execute(['codigo' => $codigo]);
        $existe = $stmt->fetchColumn();
      } while ($existe);
      
      try {
          
      // 👉 Insertar en admin_sistema
      $stmtAdmin = $pdo->prepare("INSERT INTO admin_sistema (
        admin_nombre_completo,
        admin_usuario,
        admin_password,
        admin_tipo_ident_id,
        admin_tipo_ident_nombre,
        admin_valor_ident,
        admin_codigo_especial,
        admin_email,
        admin_telefono,
        admin_movil,
        admin_sucursal,
        fecha_registro,
        admin_fecha_nacimiento
      ) VALUES (
        :nombre,
        :usuario,
        :password,
        :tipo_id,
        :tipo_nombre,
        :valor_ident,
        :codigo,
        :email,
        :telefono,
        :movil,        
        :sucursal,
        NOW(),
        :fecNacimiento
      )");

      $stmtAdmin->execute([
        'nombre'   => $nombre,
        'usuario'  => $usuario,
        'password' => $password,
        'tipo_id' => $tipoId,
        'tipo_nombre' => $tipoNombre,
        'valor_ident' => $valorIdent,
        'codigo'   => $codigo,
        'email' => $email,
        'telefono' => $telefono,
        'movil' => $movil,
        'sucursal' => $sucursal,
        'fecNacimiento' => $fecNacimiento
      ]);
      
      //Insertar sucursal
      $stmtSucursal = $pdo->prepare("INSERT INTO sucursal (        
        sucursal_nombre,
        sucursal_direccion
      ) VALUES (
        :sucursal_nombre,
        :sucursal_direccion
      )")
      $stmtSucursal->execute([
        'sucursal_nombre' => $sucursal,
        'sucursal_direccion' => null
      ])

      // 👉 Insertar en usuarios también (para que pueda loguearse normalmente)
      $stmtUser = $pdo->prepare("INSERT INTO usuario (
        usuario,
        usuario_nombre_completo,
        usuario_tipo_identificacion,        
        usuario_documento,        
        usuario_password,
        usuario_codigo_especial,        
        usuario_tipo_id,
        usuario_estado,        
        usuario_email,
        usuario_telefono,
        usuario_movil,        
        usuario_fecha_ingreso,
        usuario_rol_id,
        usuario_fecha_nacimiento,
        usuario_sucursal_id
      ) VALUES (
        :usuario,
        :nombre,
        :tipo_identificacion,        
        :documento,
        :password,
        :codigo,        
        :usuario_tipo_id,             
        :usuario_estado,             
        :email,
        :telefono,
        :movil,        
        CURDATE(),
        :rol_id,
        :fecNacimiento,
        :sucursal
      )");

      $stmtUser->execute([
        'usuario'  => $usuario,
        'nombre'   => $nombre,
        'tipo_identificacion' => $tipoId,
        'documento' => $valorIdent,
        'password' => $password,
        'codigo'   => $codigo,
        'usuario_tipo_id' => 4,     //Tipo: Informático
        'usuario_estado' => 1,       //Estado activo    
        'email' => $email,
        'telefono' => $telefono,
        'movil' => $movil,        
        'rol_id'   => 7,
        'fecNacimiento' => $fecNacimiento,
        'sucursal' => 1
      ]);
      
      $idUsuario = $pdo->lastInsertId(); // ← Aquí capturamos el ID generado

      //Obtener el usuario_rol_id del usuario insertado      
      $stmtUserData = $pdo->prepare("
        SELECT usuario_rol_id FROM usuario WHERE usuario_id = :id
      ");
      $stmtUserData->execute(['id' => $idUsuario]);
      $usuarioData = $stmtUserData->fetch(PDO::FETCH_ASSOC);
      $rolId = $usuarioData['usuario_rol_id'] ?? null;
      
      //Obtener el nombre del rol desde roles_empleado
      $stmtRol = $pdo->prepare("
        SELECT rol_nombre FROM rol_empleado WHERE rol_id = :rol_id
      ");
      $stmtRol->execute(['rol_id' => $rolId]);
      $rolNombre = $stmtRol->fetchColumn() ?? 'Administrador';
      
      // 👉 Iniciar sesión del administrador
      $_SESSION['auth'] = [
        'id'     => $idUsuario,
        'nombre' => $nombre,
        'email' => $email,
        'rol'    => $rolNombre,
        'avatar' => null
      ];
      
      // Marcar la clave como usada
      $clave_id = $_SESSION['licencia_info']['id'] ?? null;
      if ($clave_id) {
        //require_once '../app/models/Licencia.php';
        $licencia = new Licencia();
        $licencia->marcarClaveUsada($clave_id);
      }
      
      //Creación de respaldo
      $zipPath = RespaldoHelper::generarRespaldoAdmin([
        // datos del administrador fundador
        'nombre'    => $nombre,
        'usuario'   => $usuario,
        'codigo'    => $codigo,
        'sucursal'  => $sucursal,
        'rol_id'    => $rolId,
        'email'        => $email,
        'telefono'     => $telefono,
        'movil'        => $movil,
        'tipo_id'      => $tipoId,
        'tipo_nombre'  => $tipoNombre,
        'valor_ident'  => $valorIdent,
        'fecNacimiento' => $fecNacimiento,
        'fecha'     => date('Y-m-d H:i:s')
      ]);
      
      if (!file_exists($zipPath)) {
        // Manejo de error: puedes lanzar excepción, redireccionar, o mostrar mensaje
        throw new Exception("No se pudo generar el respaldo ZIP.");
      }
      
      $_SESSION['descarga_zip'] = $zipPath;
      
      // Limpiar las sesiones temporales
      unset($_SESSION['clave_activacion_valida'], $_SESSION['licencia_info']);
      
      header('Location: /respaldo/descargarRespaldo');
      exit;

      } catch (PDOException $e){
        echo "<pre style='color:red;'>❌ Error al registrar el administrador: " . $e->getMessage() . "</pre>";
        exit;
      }       
    } else {
      header('Location: /activar/ingresarClave');
      exit;
    }
  }
}
