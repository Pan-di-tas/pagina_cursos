<?php

require "conexion.php";

$id_usuario = $_GET['id_usuario'];

$consulta = "DELETE FROM usuarios WHERE id_usuario = '$id_usuario'";

$resultado = mysqli_query($conectar, $consulta);

if ($resultado) {
  echo '
  <script>
    alert("Se eliminó correctamente el dato seleccionado");
    location.href = "../ver_usuario.php";
  </script>';
} else {
  echo "No se eliminó correctamente este dato";
}
?>