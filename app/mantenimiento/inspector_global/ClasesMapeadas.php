<?php
namespace App\Mantenimiento\InspectorGlobal;

class ClasesMapeadas
{
    protected array $tipos = [
		'controllers' => 'Controllers',
		'models' => 'Models',
		'middleware' => 'Middleware',
		'helpers' => 'Helpers',
		'views' => 'Views'
	];

    protected array $mapeo = [];

    public function escanear(): array
    {
        $basePath = dirname(__DIR__, 2); // ajustable
        foreach ($this->tipos as $tipo) {
            $pathTipo = $basePath . '/' . $tipo;
            if (!is_dir($pathTipo)) continue;
            
            foreach (glob($pathTipo . '/*.php') as $archivo) {
                $nombreClase = basename($archivo, '.php');
                $this->mapeo[$tipo][] = [
                    'archivo' => $archivo,
                    'clase' => $nombreClase
                ];
            }
        }

        return $this->mapeo;
    }

    public function verResumen(): void
    {
        foreach ($this->escanear() as $tipo => $clases) {
            echo "🧩 {$tipo} (" . count($clases) . ")\n";
            foreach ($clases as $clase) {
                echo "  - {$clase['clase']}\n";
            }
            echo "\n";
        }
    }
}
