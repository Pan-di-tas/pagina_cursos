<?php

require "conexion.php";

$usuario = $_POST["usuario"];
$contrasena = $_POST["contrasena"];

$comparar = "SELECT * FROM usuarios WHERE usuario = '$usuario' AND contrasena = '$contrasena'";

$resultado = mysqli_query($conectar, $comparar);

if (mysqli_num_rows($resultado) > 0) {

  session_start();
  $_SESSION["autentificado"] = "SI";

  header("Location: ../inicio.php");
  exit();

} else {
  echo '
  <script>
    alert("Error en la autentificación");
    location.href = "../index.php";
  </script>';
}
?>