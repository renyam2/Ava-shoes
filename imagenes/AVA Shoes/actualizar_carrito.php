<?php
session_start();
require_once 'funciones.php';

if (isset($_POST['id_producto']) && isset($_POST['cantidad'])) {
    $id_producto = $_POST['id_producto'];
    $cantidad = $_POST['cantidad'];
    $stock_disponible = obtenerStockProducto($id_producto);
    
    if ($cantidad <= $stock_disponible) {
        actualizarCantidadProducto($id_producto, $cantidad);
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Stock insuficiente"]);
    }
}
?>
