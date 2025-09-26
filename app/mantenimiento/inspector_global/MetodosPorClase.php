<?php
namespace App\Mantenimiento\InspectorGlobal;

use ReflectionClass;
use ReflectionMethod;

class MetodosPorClase
{
    protected array $tipos = [
        'controllers' => 'Controllers',
        'models' => 'Models',
        'middleware' => 'Middleware',
        'helpers' => 'Helpers',
        'views' => 'Views'
    ];

    public function listar(): array
    {
        $basePath = dirname(__DIR__, 2);
        $resultado = [];

        foreach ($this->tipos as $folder => $nombreTipo) {
            $path = $basePath . '/' . $folder;
            if (!is_dir($path)) continue;

            foreach (glob($path . '/*.php') as $archivo) {
                $nombreClase = basename($archivo, '.php');
                $namespace = "App\\" . ucfirst($folder) . "\\" . $nombreClase;

                if (!class_exists($namespace)) {
                    require_once $archivo; // Intentamos cargar la clase manualmente
                }

                if (!class_exists($namespace)) continue;

                $reflection = new ReflectionClass($namespace);
                $metodos = $reflection->getMethods();

                foreach ($metodos as $metodo) {
                    $tipoAcceso = $this->getTipoAcceso($metodo);
                    $resultado[$nombreTipo][$nombreClase][] = [
                        'nombre' => $metodo->name,
                        'tipo' => $tipoAcceso,
                        'parametros' => $metodo->getNumberOfParameters()
                    ];
                }
            }
        }

        return $resultado;
    }

    protected function getTipoAcceso(ReflectionMethod $metodo): string
    {
        return $metodo->isPublic() ? 'public' :
               ($metodo->isProtected() ? 'protected' : 'private');
    }

    public function imprimir(): void
    {
        foreach ($this->listar() as $tipo => $clases) {
            echo "\n🔍 {$tipo}:\n";
            foreach ($clases as $clase => $metodos) {
                echo "  📦 {$clase} (" . count($metodos) . " métodos)\n";
                foreach ($metodos as $m) {
                    echo "    - {$m['nombre']} ({$m['tipo']} | {$m['parametros']} parámetro(s))\n";
                }
            }
        }
    }
}
