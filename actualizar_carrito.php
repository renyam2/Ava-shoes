<?php
session_start();
require_once 'funciones.php';
require_once 'cone.php';

if (isset($_POST['id_producto']) && isset($_POST['cantidad'])) {
    $idProducto = intval($_POST['id_producto']);
    $cantidad = intval($_POST['cantidad']);

    // Obtener el stock disponible
    $stmt_stock = $conn->prepare("SELECT stock FROM inventario WHERE id_producto = ?");
    $stmt_stock->bind_param("i", $idProducto);
    $stmt_stock->execute();
    $result_stock = $stmt_stock->get_result();
    $stock = $result_stock->fetch_assoc()['stock'];

    if (is_numeric($cantidad) && $cantidad > 0 && $cantidad <= $stock) {
        // Actualizar la cantidad en el carrito
        $_SESSION['carrito'][$idProducto]['cantidad'] = $cantidad;

        // Recalcular el total
        $total = 0;
        foreach ($_SESSION['carrito'] as $producto) {
            $precio = $producto['precio'];
            $cantidadProducto = $producto['cantidad'];
            $total += $precio * $cantidadProducto;
        }

        $_SESSION['total'] = $total;

        echo json_encode([
            'status' => 'success',
            'total' => number_format($total, 2)
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Cantidad inválida o excede el stock disponible'
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Datos incompletos'
    ]);
}
?>
