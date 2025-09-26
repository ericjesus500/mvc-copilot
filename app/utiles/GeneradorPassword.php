<?php
namespace App\Utiles;

class GeneradorPassword {
    private string $nombreCompleto;
    private string $documento;
    private string $fechaNacimiento;
    private string $sucursalTienda;
    private int $numeroAleatorio;

    public function __construct(string $nombreCompleto, string $documento, string $fechaNacimiento, string $sucursalTienda, int $numeroAleatorio) {
        $this->nombreCompleto = $nombreCompleto;
        $this->documento = $documento;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->sucursalTienda = $sucursalTienda;
        $this->numeroAleatorio = $numeroAleatorio;
    }

    public function generarPassword(): array {
        // Tomar iniciales del nombre en mayúsculas
        $iniciales = $this->obtenerIniciales($this->nombreCompleto);

        // Extraer últimos 4 dígitos del documento
        $doc = substr($this->documento, -4);

        // Fecha de nacimiento en formato DDMMAA
        $fecha = date('dmy', strtotime($this->fechaNacimiento));

        // 3 letras aleatorias de la sucursal
        $sucursal = substr(str_shuffle($this->sucursalTienda), 0, 3);

        // Crear base para contraseña
        $basePassword = $this->mezclarMayusMinus("{$iniciales}{$doc}{$fecha}{$sucursal}");

        // Agregar número aleatorio
        $plainPassword = $basePassword . $this->numeroAleatorio;

        // Hashear la contraseña
        $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

        return [
            'password_plana' => $plainPassword,
            'password_hash' => $hashedPassword
        ];
        
        //return $hashedPassword;
    }

    private function obtenerIniciales(string $nombre): string {
        $partes = explode(" ", trim($nombre));
        $iniciales = "";
        foreach ($partes as $palabra) {
            $iniciales .= strtoupper(substr($palabra, 0, 1));
        }
        return $iniciales;
    }

    private function mezclarMayusMinus(string $cadena): string {
        $resultado = "";
        for ($i = 0; $i < strlen($cadena); $i++) {
            $resultado .= $i % 2 == 0 ? strtoupper($cadena[$i]) : strtolower($cadena[$i]);
        }
        return $resultado;
    }
}

// Ejemplo de uso:
//$generador = new GeneradorPassword("Eric Jesus Chuye Vilchez", "12345678", "1990-08-15", "LimaCentro", rand(100, 999));
//$resultado = $generador->generarPassword();

//echo "Contraseña generada: " . $resultado['password_plana'] . "<br>";
//echo "Hash (para guardar en base de datos): " . $resultado['password_hash'];

/*
🔐 Seguridad:
password_hash() utiliza por defecto el algoritmo bcrypt, ideal para almacenar contraseñas de forma segura.

Para verificarla más adelante, usarías password_verify($inputPassword, $resultado['password_hash']).
*/
?>
