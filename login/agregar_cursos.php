<?php
require "base_datos/seguridad.php";
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>agregar_cursos</title>
  <link rel="stylesheet" href="estilos.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>

  <?php 
  include "componentes/banner.php";
  ?>

  <div class="cont_principal">

    <?php 
    include "componentes/menu.php"; 
    ?>

    <div class="cont_contenido4">
      <h2>Alta de cursos</h2>
      <hr class="linea">
      <div class="btn1">
        <a href="cursos.php">&lt;&lt; Regresar</a>
      </div>

      <div class="cont_form2">
        <form id="formulariocomentarios" action="base_datos/guardar_curso.php" method="post">
          <input type="text" id="curso" name="curso" class="elementos1" placeholder="Nombre del curso" required>
          <br>
          <input type="text" id="docente" name="docente" class="elementos1" placeholder="Nombre del docente" required>
          <br>
          <input type="text" id="horas" name="horas" class="elementos1" placeholder="Número de horas del curso" required>
          <br>
          <input type="text" id="horario" name="horario" class="elementos1" placeholder="Horario del curso" required>
          <br>
          <div class="cont_texto">
            <h3>Días del curso</h3>
          </div>
          <div class="opcion_horario">
            <div class="opcion_horario1">
              <input type="radio" id="dia1" name="dias" class="horarios" value="Lunes, Miércoles y Viernes" required>
              <br>
              <label for="dia1">Lunes, Miércoles y Viernes</label>
            </div>
            <div class="opcion_horario2">
              <input type="radio" id="dia2" name="dias" class="horarios" value="Martes, Jueves y Sábado">
              <br>
              <label for="dia2">Martes, Jueves y Sábado</label>
            </div>
            <div class="opcion_horario3">
              <input type="radio" id="dia3" name="dias" class="horarios" value="Solo Sábados">
              <br>
              <label for="dia3">Solo Sábados</label>
            </div>
          </div>
          <textarea id="objetivo" name="objetivo" class="elementos1 objetivo" placeholder="Objetivo del curso" required></textarea>
          <button id="btn_validar" type="submit" class="btn_validar1">Guardar Curso</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    $("#btn_validar").click(function () {

      if ($("#curso").val().trim() == "") {
        alert("Escribe el nombre del curso");
        $("#curso").focus();
        return false;
      }

      if ($("#docente").val().trim() == "") {
        alert("Escribe el nombre del docente");
        $("#docente").focus();
        return false;
      }

      if ($("#horas").val().trim() == "") {
        alert("Escribe el número de horas del curso");
        $("#horas").focus();
        return false;
      }

      if ($("#horario").val().trim() == "") {
        alert("Escribe el horario del curso");
        $("#horario").focus();
        return false;
      }

      if(!$(".horarios").is(":checked")) {
        alert("Selecciona los días del curso");
        $(".horarios").first().focus();
        return false;
      }

      if ($("#objetivo").val().trim() == "") {
        alert("Escribe el objetivo del curso");
        $("#objetivo").focus();
        return false;
      }

      $("#formulariocomentarios").submit();

      return false;

    });
  </script>
  <br><br>

</body>
</html>