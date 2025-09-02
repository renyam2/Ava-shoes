<?php
session_start();
require_once 'cone.php'; // Conexión a la base de datos

// Configurar la zona horaria
date_default_timezone_set('America/Mexico_City'); // Cambia a tu zona horaria

// Verificar si la solicitud es POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json_input = file_get_contents('php://input');

    if (empty($json_input)) {
        echo json_encode(['status' => 'error', 'message' => 'No se recibió contenido en la solicitud.']);
        exit;
    }

    $input = json_decode($json_input, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode(['status' => 'error', 'message' => 'Error en el formato del JSON: ' . json_last_error_msg()]);
        exit;
    }

    $amount = $input['amount'] ?? null;
    $id_sucursal = $input['id_sucursal'] ?? null;
    $productos = $input['productos'] ?? [];
    $id_transaccion = $input['token'] ?? null;

    if ($amount === null || $id_sucursal === null || empty($productos) || $id_transaccion === null) {
        echo json_encode(['status' => 'error', 'message' => 'Datos necesarios faltantes.']);
        exit;
    }

    // Iniciar una transacción
    $conn->begin_transaction();

    try {
        // Generar un folio único utilizando uniqid
        $folio_factura = date('Ymd') . '_' . uniqid(); // Generar un folio único

        // Insertar en la tabla 'venta'
        $stmt = $conn->prepare("INSERT INTO venta (fecha, monto, folio_factura, id_usuario, id_sucursal, id_transaccion, status) VALUES (NOW(), ?, ?, ?, ?, ?, 'completa')");
        $stmt->bind_param('dssis', $amount, $folio_factura, $_SESSION['id_usuario'], $id_sucursal, $id_transaccion);
        $stmt->execute();
        $id_venta = $conn->insert_id;

        $_SESSION['id_venta'] = $id_venta;

        // Insertar en la tabla 'detalles_de_venta'
        $stmt = $conn->prepare("INSERT INTO detalles_de_venta (id_venta, id_producto, cantidad, precio_unitario, subtotal, nombre) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($productos as $producto) {
            $id_producto = $producto['id_producto'];
            $cantidad_producto = isset($_SESSION['carrito'][$id_producto]['cantidad']) ? $_SESSION['carrito'][$id_producto]['cantidad'] : 1;
            $precio_unitario = $producto['precio'];
            $subtotal_producto = $precio_unitario * $cantidad_producto;
            $nombre_producto = $producto['nombre'];

            $stmt->bind_param('iiidss', $id_venta, $id_producto, $cantidad_producto, $precio_unitario, $subtotal_producto, $nombre_producto);
            $stmt->execute();

            $stmt_stock = $conn->prepare("UPDATE inventario SET stock = stock - ? WHERE id_producto = ? AND id_sucursal = ?");
            $stmt_stock->bind_param('iii', $cantidad_producto, $id_producto, $id_sucursal);
            $stmt_stock->execute();

            if ($stmt_stock->affected_rows == 0) {
                throw new Exception("Error al actualizar el stock para el producto ID: $id_producto en la sucursal ID: $id_sucursal");
            }
        }

        $conn->commit();
        unset($_SESSION['carrito']);
        echo json_encode(['status' => 'success', 'message' => 'Compra realizada exitosamente.', 'id_venta' => $id_venta]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['status' => 'error', 'message' => 'Error al guardar la compra: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Método de solicitud no permitido.']);
}

$conn->close();

?>
