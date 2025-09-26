<?php
namespace App\Controllers\Mantenimiento;

use App\Mantenimiento\InspectorGlobal\ClasesMapeadas;
use App\Mantenimiento\InspectorGlobal\MetodosPorClase;
use App\Mantenimiento\InspectorGlobal\Relaciones;
use App\Mantenimiento\InspectorGlobal\GeneradorUML;
use App\Vistas\Mantenimiento\InspectorGlobalView;

class InspectorController{
        
    public function mostrar() {
        $estructuraPath = 'descargas/estructura_inspector.json';
        $contenidoPath  = 'descargas/contenido_inspector.json';

        $archivosFaltantes = !file_exists($estructuraPath) || !file_exists($contenidoPath);
        $hayCambios        = CambiosDetectorHelper::hayCambios();

        if ($archivosFaltantes || $hayCambios) {
            $this->regenerar(); // Regenera solo si es necesario
        }

        $estructura = json_decode(file_get_contents($estructuraPath), true);
        $contenido  = json_decode(file_get_contents($contenidoPath), true);

        return $this->vista(compact('estructura', 'contenido'));
    }
    
    protected function vista(array $datos = []): void
    {
        $rutaVista = 'views/mantenimiento/InspectorGlobalView.php';

        if (!file_exists($rutaVista)) {
            throw new Exception("Vista no encontrada en {$rutaVista}");
        }

        extract($datos);
        include $rutaVista;
    }


    public function regenerar()
    {
        // Fuerza la regeneración de los archivos
        $mapeador = new ClasesMapeadas();
        $metodos = new MetodosPorClase();
        $relaciones = new Relaciones();

        $estructura = [
            'clases' => $mapeador->escanear(),
            'metodos' => $metodos->listar(),
            'relaciones' => $relaciones->escanearRelaciones()
        ];

        file_put_contents('descargas/uml_diagrama.puml', GeneradorUML::generar($estructura));
        file_put_contents('descargas/estructura_inspector.json', GeneradorUML::exportarJSON($estructura));

        InspectorGlobalView::render($estructura);
    }
}
