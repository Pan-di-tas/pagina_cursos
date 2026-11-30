<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tarea 3</title>
  <link rel="stylesheet" href="estilos.css">
  <meta name="description" content="Maquetacion con php y base de datos con validacion">
</head>

<body>

  <div class="cont_login">
    <h1>Escuela de cursos de capacitación</h1>
  </div>
  <div class="cont_form1">
    <form action="base_datos/verificar.php" method="post">
      <h2>Acceso Panel Administrativo</h2>

      <input type="text" name="usuario" class="elementos" placeholder="Usuario">
      <br>
      <input type="password" name="contrasena" class="elementos" placeholder="Contraseña">
      <br>
      <button type="submit" class="btn_validar">Login</button>
    </form>
  </div>

</body>
</html>