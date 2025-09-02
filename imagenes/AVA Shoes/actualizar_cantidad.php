<?php
require 'funciones.php';
iniciarSesionSiNoEstaIniciada();

if (!isset($_POST['id_producto']) || !isset($_POST['cantidad'])) {
    header('Location: carrito_de_compras.php');
    exit();
}

$idProducto = $_POST['id_producto'];
$nuevaCantidad = (int)$_POST['cantidad'];

$bd = obtenerConexion();
$idUsuario = $_SESSION['id_usuario'];

// Obtener la cantidad actual en el carrito y el stock del inventario
$sentencia = $bd->prepare("
    SELECT carrito.cantidad AS cantidadCarrito, producto.stock AS stockInventario, producto.precio AS precioProducto 
    FROM carrito 
    INNER JOIN producto ON carrito.id_inventario = producto.id_producto 
    WHERE carrito.id_usuario = ? AND carrito.id_inventario = ?");
$sentencia->bind_param("ii", $idUsuario, $idProducto);
$sentencia->execute();
$resultado = $sentencia->get_result();
$producto = $resultado->fetch_assoc();

if (!$producto) {
    header('Location: carrito_de_compras.php');
    exit();
}

$cantidadCarrito = $producto['cantidadCarrito'];
$stockInventario = $producto['stockInventario'];
$precioProducto = $producto['precioProducto'];

// Calcular la nueva cantidad de stock
$diferenciaCantidad = $nuevaCantidad - $cantidadCarrito;
$nuevoStock = $stockInventario - $diferenciaCantidad;

// Verificar que hay suficiente stock disponible
if ($nuevoStock < 0) {
    // Redirigir con un mensaje de error si no hay suficiente stock
    header('Location: carrito_de_compras.php?error=no_stock');
    exit();
}

// Calcular el nuevo subtotal
$nuevoSubtotal = $nuevaCantidad * $precioProducto;

// Actualizar la cantidad y el subtotal en el carrito
$sentencia = $bd->prepare("UPDATE carrito SET cantidad = ?, subtotal = ? WHERE id_usuario = ? AND id_inventario = ?");
$sentencia->bind_param("idii", $nuevaCantidad, $nuevoSubtotal, $idUsuario, $idProducto);
$sentencia->execute();

// Actualizar el stock en el inventario
$sentencia = $bd->prepare("UPDATE producto SET stock = ? WHERE id_producto = ?");
$sentencia->bind_param("ii", $nuevoStock, $idProducto);
$sentencia->execute();

header('Location: carrito_de_compras.php');
?>
