<?php
if (!isset($_POST["id_producto"])) {
    exit("No hay datos");
}

include_once "funciones.php";
eliminarProducto($_POST["id_producto"]);
header("Location: productos.php");
exit; // Asegúrate de que el script se detenga después de redirigir
?>
