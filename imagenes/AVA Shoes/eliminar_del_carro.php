<?php
require_once 'funciones.php';

iniciarSesionSiNoEstaIniciada();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idProducto = $_POST['id_producto'];
    quitarProductoDelCarrito($idProducto);
}

header('Location: carrito_de_compras.php');
exit();
?>
