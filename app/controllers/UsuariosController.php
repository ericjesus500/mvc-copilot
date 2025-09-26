<?php
namespace App\Controllers;
use App\Config\Conexion;
use App\Middlewares\AuthMiddleware;
use App\Helpers\RenderSelect;
use App\Models\Usuario;
use App\Models\TiposUsuario;
use App\Utiles\GeneradorPassword;
use App\Helpers\CodigoHelper;
use PDO;

class UsuariosController {

  // Vista protegida con layout y datos precargados
  public function viewAdministrarUsuarios() {
    AuthMiddleware::verificarSesion();
    $pdo = Conexion::getConexion();
    
    $tiposUsuario = TiposUsuario::listarTipoUsuario();
    $dataSelectIdentificacion = RenderSelect::renderSelectTipoIdentificacion();
    $dataSelectRoles = RenderSelect::renderSelectRol();
    $dataSelectSucursal = RenderSelect::renderSelectSucursal();

    // Variables disponibles en la vista
    $contenido = '../app/views/usuarios/viewAdministrarUsuarios.php';
    require_once '../app/views/layout/layoutSistema.php';
  }
    
  public function listarUsuarios() {
    try {
      $pdo = Conexion::getConexion();

      $sql = "
        SELECT u.usuario_id, u.usuario_nombre_completo, u.usuario_codigo_especial, u.usuario, u.usuario_password_plana, u.usuario_movil,
        tu.tipo_usuario_nombre AS tipo_usuario, r.rol_nombre AS rol
        FROM usuario u
        JOIN tipo_usuario tu ON u.usuario_tipo_id = tu.tipo_usuario_id
        LEFT JOIN rol_empleado r ON u.usuario_rol_id = r.rol_id
        ORDER BY u.usuario_id DESC
      ";

      $usuarios = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

      // 👉 Detectar si es AJAX directamente aquí
      $esAjax = (
        isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
        strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
      ) || (
        isset($_SERVER['CONTENT_TYPE']) &&
        strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false
      );

      if ($esAjax) {
        header('Content-Type: application/json');
        echo json_encode($usuarios);
        exit;
      }

      // Si no es AJAX, puedes redirigir, lanzar error, o mostrar vista alternativa
      echo "Este endpoint está disponible solo para peticiones AJAX.";
      exit;

    } catch (Exception $e) {
      echo json_encode(['error' => true, 'mensaje' => $e->getMessage()]);
      exit;
    }
  }
  
  //Crea un Usuario
  public function crearUsuario(){
    
    header('Content-Type: application/json');

    $data = json_decode(file_get_contents('php://input'), true);

    // Validar campos obligatorios
    $camposObligatorios = ['tipo_usuario', 'tipo_identificacion', 'documento', 'nombre_completo', ];
    foreach ($camposObligatorios as $campo) {
      if (empty($data[$campo])) {
        echo json_encode(['error' => "El campo '$campo' es obligatorio."]);
        exit;
      }
    }
    
    //Generar Password
    $numeroAleatorio = random_int(1, 100);
    $password = new GeneradorPassword($data['nombre_completo'], $data['documento'], $data['fec_nacimiento'], $data['sucursal'], $numeroAleatorio);
    $passwResult = $password -> generarPassword();
    
    //Generar codigo especial
    $codigoEsp = CodigoHelper::generarCodigoEspecial($data['nombre_completo'], $data['sucursal']);
  
    try {
      $pdo = Conexion::getConexion();

      $sql = "INSERT INTO usuario (    
        usuario_tipo_identificacion,
        usuario_documento,
        usuario,
        usuario_nombre_completo,
        usuario_email,
        usuario_password,
        usuario_codigo_especial,
        usuario_telefono,
        usuario_movil,
        usuario_direccion,
        usuario_tipo_id,
        usuario_rol_id,    
        usuario_fecha_ingreso,
        usuario_estado,
        usuario_fecha_nacimiento,
        usuario_sucursal_id,
        usuario_password_plana
      ) VALUES (
        :tipo_ident, :documento, :usuario, :nombre, :email, :password, :cod_especial, :telefono, :movil, :direccion, :tipo_usuario, :rol,  :fec_ingreso, :estado, :fecNacimiento, :sucursal, :password_plana
      )";

      $stmt = $pdo->prepare($sql);

      $stmt->execute([    
        ':tipo_ident'   => $data['tipo_identificacion'],
        ':documento'    => $data['documento'],
        ':usuario'      => $data['usuario'],
        ':nombre'       => $data['nombre_completo'],
        ':email'        => $data['email'],
        ':password'     => $passwResult['password_hash'],
        ':cod_especial'  => $codigoEsp,
        ':telefono'     => $data['telefono'] ?? null,
        ':movil'        => $data['movil'] ?? null,
        ':direccion'    =>  $data['direccion'],
        ':tipo_usuario' => $data['tipo_usuario'],
        ':rol'          => !empty($data['rol_empleado']) ? $data['rol_empleado'] : null,    
        ':fec_ingreso'  =>  $data['fec_ingreso'],    
        ':estado' => $data['usuario_estado'],
        ':fecNacimiento' => $data['fec_nacimiento'],
        ':sucursal' => $data['sucursal'],
        ':password_plana' => $passwResult['password_plana']
      ]);

      echo json_encode(['exito' => true]);

    } catch (PDOException $e) {
      echo json_encode(['error' => 'Error al registrar el usuario: ' . $e->getMessage()]);
    }
  
  }
  
  // Maneja la actualización de un usuario vía JSON/AJAX
  public function actualizarUsuario() {
    header('Content-Type: application/json');

    try {
      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);

        $usuario = new Usuario();
        $ok = $usuario->actualizar($data);

        echo json_encode($ok
          ? ['success' => 'Usuario actualizado correctamente.']
          : ['error' => 'No se pudo actualizar.']);
        exit;
      } else {
        echo json_encode(['error' => 'Método no permitido']);
        exit;
      }
    } catch (Throwable $e) {
      echo json_encode(['error' => 'Excepción capturada: ' . $e->getMessage()]);
      exit;
    }
  }
  
  public function buscarUsuario(){
    header('Content-Type: application/json');    

    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['codigo'] ?? null;

    if (!$id) {
      echo json_encode(['error' => 'ID no proporcionado.']);
      exit;
    }

    $conexion = Conexion::getConexion();
    $sql = "SELECT * FROM usuario WHERE usuario_id = :id LIMIT 1";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    echo $usuario    
      ? json_encode($usuario)
      : json_encode(['error' => 'Usuario no encontrado.']);
  }
}
