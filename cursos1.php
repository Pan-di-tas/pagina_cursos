<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cursos</title>
  <link rel="stylesheet" href="estilos1.css">
</head>

<body>

  <?php 
  include "componentes/cabecera.php"; 
  ?>

  <?php 
  require "login/base_datos/conexion.php";

  $datos = "SELECT * FROM cursos ORDER BY id_cursos ASC";
  $resultado = mysqli_query($conectar, $datos);

  if (mysqli_num_rows($resultado) == 0) {
    echo "No hay datos.";
    }?>

    <table class="tabladatos1">
      <tr>
        <th>Nombre del curso</th>
        <th>Nombre del docente</th>
        <th># Horas</th>
        <th>Horario del curso</th>
        <th>Días del curso</th>
        <th>Objetivo del curso</th>
        <th>Temario del curso</th>
      </tr>

      <?php while ($fila = $resultado->fetch_assoc()) { ?>

      <tr>
        <td><?php echo $fila['curso']; ?></td>
        <td><?php echo $fila['docente']; ?></td>
        <td><?php echo $fila['horas']; ?></td>
        <td><?php echo $fila['horario']; ?></td>
        <td><?php echo $fila['dias']; ?></td>
        <td><?php echo $fila['objetivo']; ?></td>
        <td>
          <a href="inscribete.php">Inscríbete Ahora</a>
        </td>
      </tr>

      <?php
      }
      ?>

    </table>
    <br><br>

  <?php 
  include "componentes/pie.php"; 
  ?>

</body>
</html>