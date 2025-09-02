<?php
session_start();

if (isset($_POST['id_producto']) && isset($_POST['cantidad'])) {
    $idProducto = $_POST['id_producto'];
    $cantidad = $_POST['cantidad'];

    // Asegúrate de que la cantidad es un número válido
    if (is_numeric($cantidad) && $cantidad > 0) {
        $_SESSION['carrito'][$idProducto]['cantidad'] = $cantidad;

        // Aquí puedes actualizar la cantidad en la base de datos si es necesario
        // ...

        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Cantidad inválida']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Datos incompletos']);
}
?>
