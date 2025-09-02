<?php
session_start();
require_once 'funciones.php';

iniciarSesionSiNoEstaIniciada();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['id_producto']) && isset($_POST['id_sucursal'])) {
        $idProducto = $_POST['id_producto'];
        $idUsuario = $_SESSION['id_usuario'];
        $idSucursal = $_POST['id_sucursal'];

        try {
            if (quitarProductoDelCarrito($idProducto, $idUsuario, $idSucursal)) {
                $_SESSION['mensaje'] = "Producto eliminado del carrito exitosamente.";
            } else {
                $_SESSION['error'] = "Error al eliminar el producto del carrito.";
            }
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: carrito_de_compras.php');
        exit();
    } else {
        echo "Error: id_producto o id_sucursal no están definidos.";
    }
}
?>
