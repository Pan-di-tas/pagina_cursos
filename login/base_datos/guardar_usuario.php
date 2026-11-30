<?php

require "conexion.php";

$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];
$tipo = $_POST['tipo'];

$verificar_usuario = mysqli_query($conectar, "SELECT * FROM usuarios WHERE usuario = '$usuario'");

if (mysqli_num_rows($verificar_usuario) > 0) {
  echo '
  <script>
    alert("Este usuario ya está registrado, por favor agrega otro usuario.");
    location.href = "../alta_usuario.php";
  </script>';
  exit();
}

$insertar = "INSERT INTO usuarios (usuario, contrasena, tipo)
VALUES ('$usuario', '$contrasena', '$tipo')";

$query = mysqli_query($conectar, $insertar);

if ($query) {
  echo '
  <script>
    alert("Se guardaron correctamente los datos.");
    location.href = "../alta_usuario.php";
  </script>';
} else {
  echo '
  <script>
    alert("No se guardó correctamente.");
    location.href = "../alta_usuario.php";
  </script>';
}
?>