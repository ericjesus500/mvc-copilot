<?php

namespace App\Mantenimiento\InspectorGlobal;

class Relaciones
{
    protected array $tipos = [
        'controllers' => 'Controllers',
        'models' => 'Models',
        'middleware' => 'Middleware',
        'helpers' => 'Helpers'
    ];

    public function escanearRelaciones(): array
    {
        $basePath = dirname(__DIR__, 2);
        $relaciones = [];

        foreach ($this->tipos as $folder => $nombreTipo) {
            $path = $basePath . '/' . $folder;
            if (!is_dir($path)) continue;

            foreach (glob($path . '/*.php') as $archivo) {
                $contenido = file_get_contents($archivo);
                $origen = basename($archivo, '.php');
                $relaciones[$nombreTipo][$origen] = [];

                foreach ($this->tipos as $buscadoFolder => $buscadoTipo) {
                    // Buscamos coincidencias tipo new Clase, Clase::metodo, use Clase
                    preg_match_all('/\b(?:new|use|\:\:)\s+(\w+)(?!\\)/', $contenido, $coincidencias);
                    $usadas = array_unique($coincidencias[1]);

                    foreach ($usadas as $claseUsada) {
                        $relaciones[$nombreTipo][$origen][] = [
                            'usa' => $claseUsada,
                            'tipo' => $buscadoTipo
                        ];
                    }
                }
            }
        }

        return $relaciones;
    }

    public function imprimir(): void
    {
        foreach ($this->escanearRelaciones() as $tipo => $clases) {
            echo "\n📘 {$tipo}:\n";
            foreach ($clases as $origen => $usos) {
                echo "  📦 {$origen} →\n";
                foreach ($usos as $rel) {
                    echo "    - usa {$rel['usa']} ({$rel['tipo']})\n";
                }
            }
        }
    }
}
