<?php
// Archivo: app/Mantenimiento/InspectorGlobal/index.php

use App\Mantenimiento\InspectorGlobal\ClasesMapeadas;
use App\Mantenimiento\InspectorGlobal\MetodosPorClase;
use App\Mantenimiento\InspectorGlobal\Relaciones;
use App\Mantenimiento\InspectorGlobal\GeneradorUML;

$mapeador = new ClasesMapeadas();
$metodos = new MetodosPorClase();
$relaciones = new Relaciones();

// Armamos la estructura completa
$estructura = [
    'clases' => $mapeador->escanear(),
    'metodos' => $metodos->listar(),
    'relaciones' => $relaciones->escanearRelaciones()
];

// Generamos UML
$uml = GeneradorUML::generar($estructura);
file_put_contents('uml_diagrama.puml', $uml);

// Si querés también exportar como JSON
$json = GeneradorUML::exportarJSON($estructura);
file_put_contents('estructura_inspector.json', $json);
