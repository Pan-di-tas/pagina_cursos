<?php

$host = "localhost";
$user = "root";
$contrasena = "";
$bd = "pagina_cursos";

$conectar = mysqli_connect($host, $user, $contrasena, $bd);

if (!$conectar) {
  echo "No se pudo conectar a la base de datos";
  exit();
}
?>