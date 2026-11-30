<?php

require "conexion.php";

$id_cursos = $_GET['id_cursos'];

$consulta = "DELETE FROM cursos WHERE id_cursos = '$id_cursos'";

$resultado = mysqli_query($conectar, $consulta);

if ($resultado) {
  echo '
  <script>
    alert("Se eliminó correctamente el dato seleccionado");
    location.href = "../ver_cursos.php";
  </script>';
} else {
  echo "No se eliminó correctamente este dato";
}
?>