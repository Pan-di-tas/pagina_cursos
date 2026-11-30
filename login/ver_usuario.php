<?php
require "base_datos/seguridad.php";
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ver usuarios</title>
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

    <div class="cont_contenido3">
      <h2>Ver usuarios</h2>
      <hr class="linea">

      <div class="btn1">
        <a href="usuarios.php">&lt;&lt; Regresar</a>
      </div>

      <?php
      require "base_datos/conexion.php";

      $datos = "SELECT * FROM usuarios ORDER BY id_usuario ASC";
      $resultado = mysqli_query($conectar, $datos);

      if (mysqli_num_rows($resultado) == 0) {
        echo "No hay datos.";
      }
      ?>

      <table class="tabladatos">
        <tr>
          <th>ID</th>
          <th>Usuario</th>
          <th>Contraseña</th>
          <th>Tipo de Usuario</th>
          <th>Eliminar</th>
        </tr>

        <?php
        while ($fila = $resultado->fetch_assoc()) {
        ?>

          <tr>
            <td><?php echo $fila['id_usuario']; ?></td>
            <td><?php echo $fila['usuario']; ?></td>
            <td><?php echo $fila['contrasena']; ?></td>
            <td><?php echo $fila['tipo']; ?></td>
            <td>
              <a href="#" onclick="validar('base_datos/eliminar_usuario.php?id_usuario=<?php echo $fila['id_usuario']; ?>'); return false;">Eliminar</a>
            </td>
          </tr>

        <?php
        }
        ?>

      </table>
      <br><br>
    </div>
  </div>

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