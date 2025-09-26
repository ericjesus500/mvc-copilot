<?php
namespace App\Helpers;

class ValidadorUnicidad {
  private $pdo;

  public function __construct($pdo) {
    $this->pdo = $pdo;
  }

  /**
   * Verifica si existe un valor en una tabla y campo específicos
   * @param string $tabla → nombre de la tabla (usuarios, empleados, etc.)
   * @param string $campo → nombre del campo (email, documento, etc.)
   * @param string|int $valor → valor a buscar
   * @param string|null $excluirCampo → opcional: campo de exclusión (para actualizaciones)
   * @param string|int|null $excluirValor → opcional: valor a excluir
   * @return bool → true si existe
   */
  public function existe($tabla, $campo, $valor, $excluirCampo = null, $excluirValor = null) {
    $sql = "SELECT COUNT(*) FROM {$tabla} WHERE {$campo} = :valor";

    if ($excluirCampo && $excluirValor !== null) {
      $sql .= " AND {$excluirCampo} != :excluirValor";
    }

    $stmt = $this->pdo->prepare($sql);
    $stmt->bindValue(':valor', $valor);

    if ($excluirCampo && $excluirValor !== null) {
      $stmt->bindValue(':excluirValor', $excluirValor);
    }

    $stmt->execute();
    return $stmt->fetchColumn() > 0;
  }
}
