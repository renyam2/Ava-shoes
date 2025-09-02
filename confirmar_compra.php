<?php
session_start();
require_once 'cone.php';

// Verificar si la sesión contiene el ID de la venta
if (!isset($_SESSION['id_venta'])) {
    // Mensaje de depuración si el ID de la venta no está en la sesión
    echo "ID de venta no encontrado en la sesión.";
    exit;
}

// Obtener el ID de la venta desde la sesión
$id_venta = $_SESSION['id_venta'];

// Preparar y ejecutar la consulta para obtener la información de la venta junto con la sucursal
$stmt = $conn->prepare("
    SELECT v.*, s.descripcion AS lugar_entrega 
    FROM venta v
    LEFT JOIN sucursal s ON v.id_sucursal = s.id_sucursal
    WHERE v.id_venta = ?
");
$stmt->bind_param("i", $id_venta);
$stmt->execute();
$venta_result = $stmt->get_result();

// Verificar si se obtuvo una venta
if ($venta_result->num_rows === 0) {
    echo "No se encontró la venta con ID: $id_venta.";
    exit;
}

$venta = $venta_result->fetch_assoc();

// Preparar y ejecutar la consulta para obtener los detalles de la venta
$stmt = $conn->prepare("
    SELECT d.id_producto, p.nombre AS producto, d.cantidad, d.precio_unitario AS precio, d.subtotal
    FROM detalles_de_venta d
    JOIN producto p ON d.id_producto = p.id_producto
    WHERE d.id_venta = ?
");
$stmt->bind_param("i", $id_venta);
$stmt->execute();
$detalles_venta = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Cerrar la conexión
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Confirmación de Compra</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h2>Confirmación de Compra</h2>
    <p>Gracias por tu compra. Aquí están los detalles de tu pedido:</p>
    
    <table class="table">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($detalles_venta as $detalle) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($detalle['producto']); ?></td>
                    <td><?php echo htmlspecialchars($detalle['cantidad']); ?></td>
                    <td>$<?php echo number_format($detalle['precio'], 2); ?></td>
                    <td>$<?php echo number_format($detalle['subtotal'], 2); ?></td>
                </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-right"><strong>Total</strong></td>
                <td>$<?php echo number_format($venta['monto'], 2); ?></td>
            </tr>
            <tr>
                <td colspan="3" class="text-right"><strong>Lugar de Entrega</strong></td>
                <td><?php echo htmlspecialchars($venta['lugar_entrega']); ?></td>
            </tr>
        </tfoot>
    </table>
    <a href="factura.php" class="btn btn-primary">Facturar</a>
    <a href="index_cliente.php" class="btn btn-primary">Volver</a>
</div>
</body>
</html>
