<?php
session_start();
include('cone.php');
require_once 'funciones.php';

iniciarSesionSiNoEstaIniciada();

$idUsuario = $_SESSION['id_usuario'];
$fecha = date('Y-m-d');
$monto = 100.00;
$cantidad = 1;
$descripcion = "Compra de tenis deportivos";

$bd = obtenerConexion();
$sentencia = $bd->prepare("INSERT INTO venta(fecha, monto, cantidad, descripcion, id_usuario) VALUES(?, ?, ?, ?, ?)");
$sentencia->bind_param("sdiss", $fecha, $monto, $cantidad, $descripcion, $idUsuario);
$sentencia->execute();

$_SESSION['id_venta'] = $bd->insert_id;

header('Location: carrito_de_compras.php');
?>
