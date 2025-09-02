<?php
// Incluir el archivo de conexión a la base de datos
require_once('cone.php');

// Cargar la biblioteca TCPDF
require_once('');

$sentenciaSQL=$conexion->prepare("SELECT * from venta");
$sentenciaSQ->execute();
$venta=$sentenciaSQ->fetchAll(PDO::FETCH_ASSOC);




$conn->close();
?>
