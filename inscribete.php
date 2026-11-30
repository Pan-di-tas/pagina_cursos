<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tarea 3 .- Programacion usuario y contraseña con BD</title>
  <link rel="stylesheet" href="estilos1.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>

  <?php 
  include "componentes/cabecera.php"; 
  ?>

  <div class="cont_principal">
    <div class="cont_contenido4">
      <h2>Inscripción de cursos</h2>
      <div class="cont_form2">
        <form id="formulariocomentarios" action="base_datos/guardar_inscripcion.php" method="post">
          <input type="text" id="nombre" name="nombre" class="elementos1" placeholder="Escribe tu nombre">
          <br>
          <input type="email" id="correo" name="correo" class="elementos1" placeholder="Cual es tu email">
          <br>
          <input type="text" id="telefono" name="telefono" class="elementos1" placeholder="9999 99 99 99" maxlength="10">
          <br>
          <select id="curso" name="curso" class="elementos1">
            <option value="">Escoge tu curso</option>

            <?php
            require "login/base_datos/conexion.php";
            /** @var mysqli $conectar */

            $datos = "SELECT * FROM cursos ORDER BY id_cursos ASC";
            $resultado = mysqli_query($conectar, $datos);

            while ($fila = $resultado->fetch_assoc()) {
            ?>

              <option value="<?php echo $fila['curso']; ?>">
                <?php echo $fila['curso']; ?>
              </option>

            <?php
            }
            ?>

          </select>
          <br>
          <select id="pago" name="pago" class="elementos1">
            <option value="">Forma de pago</option>
            <option value="Efectivo">Efectivo</option>
            <option value="Tarjeta">Tarjeta</option>
            <option value="Transferencia">Transferencia</option>
          </select>
          <br>
          <textarea id="comentarios" name="comentarios" class="elementos1 comentarios" placeholder="Dejanos tus comentarios"></textarea>
          <br>
          <button id="btn_validar" type="button" class="btn_validar1">Enviar</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    $("#btn_validar").click(function () {

      if ($("#nombre").val().trim() == "") {
        alert("Escribe tu nombre");
        $("#nombre").focus();
        return false;
      }

      if ($("#correo").val().trim() == "") {
        alert("Escribe tu correo electrónico");
        $("#correo").focus();
        return false;
      }

      if (!$("#correo")[0].checkValidity()) {
        alert("Escribe un correo electrónico válido");
        $("#correo").focus();
        return false;
      }

      if ($("#telefono").val().trim() == "") {
        alert("Escribe tu número de teléfono");
        $("#telefono").focus();
        return false;
      }

      if (!/^[0-9]{10}$/.test($("#telefono").val())) {
        alert("El teléfono debe contener 10 números");
        $("#telefono").focus();
        return false;
      }

      if ($("#curso").val() == "") {
        alert("Selecciona un curso");
        $("#curso").focus();
        return false;
      }

      if ($("#pago").val() == "") {
        alert("Selecciona una forma de pago");
        $("#pago").focus();
        return false;
      }

      if ($("#comentarios").val().trim() == "") {
        alert("Escribe tus comentarios");
        $("#comentarios").focus();
        return false;
      }

      $("#formulariocomentarios").submit();

      return false;

    });
  </script>
  <br><br>

  <?php 
  include "componentes/pie.php"; 
  ?>

</body>
</html>