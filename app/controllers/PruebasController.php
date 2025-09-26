<?php
namespace App\Controllers;
use App\Helpers\RenderSelect;

class PruebasController {
  
  public function verFormularioPrueba(){
    $dataSelectIdentificacion = RenderSelect::renderSelectTipoIdentificacionOscuro();
    require_once "../app/views/pruebas/viewFormularios.php";
  }
}

