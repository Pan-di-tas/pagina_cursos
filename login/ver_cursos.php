<?php
require "base_datos/seguridad.php";
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ver cursos</title>
  <link rel="stylesheet" href="estilos.css">
</head>

<body>

  <?php 
  include "componentes/banner.php";
   ?>

  <div class="cont_principal">

    <?php 
    include "componentes/menu.php"; 
    ?>

    <div class="cont_contenido5">
      <h2>Ver cursos</h2>
      <hr class="linea">

      <div class="btn1">
        <a href="cursos.php">&lt;&lt; Regresar</a>
      </div>

      <?php
      require "base_datos/conexion.php";

      $datos = "SELECT * FROM cursos ORDER BY id_cursos ASC";
      $resultado = mysqli_query($conectar, $datos);

      if (mysqli_num_rows($resultado) == 0) {
        echo "No hay datos.";
      }
      ?>

      <table class="tabladatos1">
        <tr>
          <th>ID</th>
          <th>Nombre del curso</th>
          <th>Nombre del docente</th>
          <th># Horas</th>
          <th>Horario del curso</th>
          <th>Días del curso</th>
          <th>Objetivo del curso</th>
          <th>Eliminar</th>
        </tr>

        <?php
        while ($fila = $resultado->fetch_assoc()) {
        ?>

          <tr>
            <td><?php echo $fila['id_cursos']; ?></td>
            <td><?php echo $fila['curso']; ?></td>
            <td><?php echo $fila['docente']; ?></td>
            <td><?php echo $fila['horas']; ?></td>
            <td><?php echo $fila['horario']; ?></td>
            <td><?php echo $fila['dias']; ?></td>
            <td><?php echo $fila['objetivo']; ?></td>
            <td>
              <a href="#" onclick="validar('base_datos/eliminar_curso.php?id_cursos=<?php echo $fila['id_cursos']; ?>'); return false;">Eliminar</a>
            </td>
          </tr>

        <?php
        }
        ?>

      </table>
      <br><br>
    </div>
  </div>

  <!-- valiacion -->

  <script>
    function validar(url) {
      var eliminar = confirm("¿Realmente deseas eliminar el dato?");

      if (eliminar == true) {
        window.location = url;
      }
    }
  </script>

</body>
</html>