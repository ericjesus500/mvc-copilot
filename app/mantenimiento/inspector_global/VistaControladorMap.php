<?php
namespace App\Mantenimiento\InspectorGlobal;

class VistaControladorMap
{
    protected string $carpetaControladores = 'controllers';
    protected string $carpetaVistas = 'views';

    public function mapear(): array
    {
        $basePath = dirname(__DIR__, 2);
        $controladores = glob($basePath . '/' . $this->carpetaControladores . '/*.php');
        $mapeo = [];

        foreach ($controladores as $archivo) {
            $contenido = file_get_contents($archivo);
            $nombreClase = basename($archivo, '.php');
            $mapeo[$nombreClase] = [];

            // Buscamos coincidencias tipo: view('nombre.vista')
            preg_match_all("/view\(['\"](.+?)['\"]\)/", $contenido, $coincidencias);
            $vistasUsadas = array_unique($coincidencias[1]);

            foreach ($vistasUsadas as $vista) {
                $mapeo[$nombreClase][] = $vista;
            }
        }

        return $mapeo;
    }

    public function imprimir(): void
    {
        foreach ($this->mapear() as $controlador => $vistas) {
            echo "\n🎨 {$controlador} usa vistas:\n";
            foreach ($vistas as $vista) {
                echo "  - 📄 {$vista}.blade.php\n";
            }
        }
    }
}
