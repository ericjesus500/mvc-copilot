<?php
namespace App\Mantenimiento\InspectorGlobal;

class GeneradorUML
{
    public static function generar(array $estructura): string
    {
        $uml = "@startuml\n";

        // Clases y métodos
        foreach ($estructura['metodos'] as $tipo => $clases) {
            foreach ($clases as $clase => $metodos) {
                $uml .= "class {$clase} {\n";
                foreach ($metodos as $metodo) {
                    $uml .= "  {$metodo['tipo']} {$metodo['nombre']}()\n";
                }
                $uml .= "}\n";
            }
        }

        // Relaciones entre clases
        foreach ($estructura['relaciones'] as $tipo => $clases) {
            foreach ($clases as $origen => $usos) {
                foreach ($usos as $rel) {
                    $uml .= "{$origen} --> {$rel['usa']}\n";
                }
            }
        }

        $uml .= "@enduml";
        return $uml;
    }

    public static function exportarJSON(array $estructura): string
    {
        return json_encode($estructura, JSON_PRETTY_PRINT);
    }
}
