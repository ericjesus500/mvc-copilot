<?php
namespace App\Helpers;

trait AjaxTrait {
  public static function esAjax(): bool {
    return (
      isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
      strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
    ) || (
      isset($_SERVER['CONTENT_TYPE']) &&
      strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false
    );
  }
}
