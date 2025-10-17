<?php

$host = "localhost";
$user = "root";
$clave = "";
$bd   = "card";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!function_exists('db')) {
  function db(): mysqli {
    static $cn = null;
    if ($cn === null) {
      $cn = mysqli_connect($GLOBALS['host'], $GLOBALS['user'], $GLOBALS['clave'], $GLOBALS['bd']);
      if (!$cn) { exit("No se pudo conectar a la base de datos"); }
      $cn->set_charset('utf8mb4');
    }
    return $cn;
  }
}
