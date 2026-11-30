<?php

session_start();
session_destroy();

echo '
<script>
  alert("Se cerró la sesión correctamente.");
  location.href = "../index.php";
</script>';
?>