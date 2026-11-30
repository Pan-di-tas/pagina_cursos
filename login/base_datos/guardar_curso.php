<?php

require "conexion.php";

$curso = $_POST['curso'];
$docente = $_POST['docente'];
$horas = $_POST['horas'];
$horario = $_POST['horario'];
$dias = $_POST['dias'];
$objetivo = $_POST['objetivo'];

$verificar_cursos = mysqli_query($conectar, "SELECT * FROM cursos WHERE curso = '$curso'");

if (mysqli_num_rows($verificar_cursos) > 0) {
  echo '
  <script>
    alert("Este curso ya está registrado, por favor agrega otro curso.");
    location.href = "../agregar_cursos.php";
  </script>';
  exit();
}

$insertar = "INSERT INTO cursos (curso, docente, horas, horario, dias, objetivo)
VALUES ('$curso', '$docente', '$horas', '$horario', '$dias', '$objetivo')";

$query = mysqli_query($conectar, $insertar);

if ($query) {
  echo '
  <script>
    alert("Se guardaron correctamente los datos.");
    location.href = "../agregar_cursos.php";
  </script>';
} else {
  echo '
  <script>
    alert("No se guardó correctamente.");
    location.href = "../agregar_cursos.php";
  </script>';
}
?>