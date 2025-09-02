<?php
session_start();
require_once 'funciones.php'; // Incluye el archivo funciones.php

iniciarSesionSiNoEstaIniciada();

// Verificar si id_producto está presente en la URL
if (!isset($_GET['id'])) {
    die("Error: No se ha proporcionado el ID del producto.");
}

$idProducto = $_GET['id'];

// Verificar si id_venta está presente en la sesión
if (!isset($_SESSION['id_venta'])) {
    // Redirigir a crear_venta.php antes de agregar al carrito
    header("Location: crear_venta.php?redirect_to=agregar_al_carrito.php?id=$idProducto");
    exit();
}

$idVenta = $_SESSION['id_venta']; // Obtener id_venta de la sesión
$idUsuario = $_SESSION['id_usuario']; // Obtener id_usuario de la sesión

try {
    agregarProductoAlCarrito($idProducto, $idVenta, $idUsuario);
    $_SESSION['mensaje'] = "Producto agregado al carrito exitosamente.";
    header('Location: carrito_de_compras.php'); // Redirigir a carrito_de_compras.php
    exit();
} catch (Exception $e) {
    $_SESSION['mensaje'] = "Error: " . $e->getMessage();
    header('Location: shop.php'); // Redirigir a shop.php en caso de error
    exit();
}
?>
