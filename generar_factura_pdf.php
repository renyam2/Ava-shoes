<?php
require('pdf/fpdf.php');
require_once('cone.php');
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$conn->set_charset("utf8");

if (!isset($_SESSION['id_venta'])) {
    die('El ID de la venta no está especificado en la sesión.');
}
$id_venta = intval($_SESSION['id_venta']);

// Obtener los datos de la venta, usuario y sucursal
$stmt = $conn->prepare("
    SELECT v.folio_factura, v.fecha, v.monto, u.nombre, u.apellido_paterno, u.apellido_materno, u.rfc, u.correo, s.descripcion AS sucursal
    FROM venta v
    JOIN usuario u ON v.id_usuario = u.id_usuario
    LEFT JOIN sucursal s ON v.id_sucursal = s.id_sucursal
    WHERE v.id_venta = ?");
$stmt->bind_param('i', $id_venta);
$stmt->execute();
$stmt->bind_result($folio_factura, $fecha, $monto, $nombre, $apellido_paterno, $apellido_materno, $rfc, $correo, $sucursal);
$stmt->fetch();
$stmt->close();

// Calcular el subtotal sin IVA y la cantidad de IVA
$subtotal_sin_iva = $monto / 1.16;
$iva = $monto - $subtotal_sin_iva;

// Obtener los detalles de la venta
$stmt = $conn->prepare("
    SELECT d.id_producto, p.nombre, d.cantidad, d.precio_unitario, d.subtotal
    FROM detalles_de_venta d
    JOIN producto p ON d.id_producto = p.id_producto
    WHERE d.id_venta = ?");
$stmt->bind_param('i', $id_venta);
$stmt->execute();
$stmt->bind_result($id_producto, $nombre_producto, $cantidad, $precio_unitario, $subtotal);

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetMargins(15, 20, 15);
$pdf->SetFont('Arial', 'B', 18);

$pdf->Image('C:\xampp\htdocs\AVAShoes\imagenes\logo_ava.jpeg', 10, 10, 30);
$pdf->Ln(20);

$pdf->Cell(0, 10, utf8_decode('AVA Shoes'), 0, 1, 'C');
$pdf->Ln(10);

$pdf->SetFont('Arial', 'B', 12);

$pdf->SetFillColor(144, 238, 144); // Verde limón para títulos de campos
$pdf->SetTextColor(0, 0, 0); // Texto negro

$pdf->Cell(60, 10, utf8_decode('Folio de Factura:'), 1, 0, 'L', true);
$pdf->SetFillColor(176, 196, 222); // Azul para los datos
$pdf->Cell(0, 10, utf8_decode($folio_factura), 1, 1, 'L', true);

$pdf->SetFillColor(144, 238, 144);
$pdf->Cell(60, 10, utf8_decode('Fecha:'), 1, 0, 'L', true);
$pdf->SetFillColor(176, 196, 222);
$pdf->Cell(0, 10, $fecha, 1, 1, 'L', true);

$pdf->Ln(10);

// Añadir la sucursal a la factura
$pdf->SetFillColor(144, 238, 144);
$pdf->Cell(60, 10, utf8_decode('Sucursal:'), 1, 0, 'L', true);
$pdf->SetFillColor(176, 196, 222);
$pdf->Cell(0, 10, utf8_decode($sucursal), 1, 1, 'L', true);

$pdf->Ln(10);

$pdf->SetFillColor(255, 255, 255); // Blanco para el fondo
$pdf->Cell(0, 10, utf8_decode('Datos de Facturación'), 1, 1, 'C', true);

$pdf->SetFillColor(144, 238, 144);
$pdf->Cell(60, 10, utf8_decode('Nombre:'), 1, 0, 'L', true);
$pdf->SetFillColor(176, 196, 222);
$pdf->Cell(0, 10, utf8_decode($nombre) . ' ' . utf8_decode($apellido_paterno) . ' ' . utf8_decode($apellido_materno), 1, 1, 'L', true);

$pdf->SetFillColor(144, 238, 144);
$pdf->Cell(60, 10, utf8_decode('RFC:'), 1, 0, 'L', true);
$pdf->SetFillColor(176, 196, 222);
$pdf->Cell(0, 10, utf8_decode($rfc), 1, 1, 'L', true);

$pdf->SetFillColor(144, 238, 144);
$pdf->Cell(60, 10, utf8_decode('Correo Electrónico:'), 1, 0, 'L', true);
$pdf->SetFillColor(176, 196, 222);
$pdf->Cell(0, 10, utf8_decode($correo), 1, 1, 'L', true);
$pdf->Ln(10);

// Ajustar la tabla de productos para alinearla con el resto de las celdas
$pdf->SetFillColor(144, 238, 144); // Verde limón para los encabezados de la tabla de productos
$pdf->Cell(60, 10, utf8_decode('Producto'), 1, 0, 'C', true);
$pdf->Cell(30, 10, utf8_decode('Cantidad'), 1, 0, 'C', true);
$pdf->Cell(40, 10, utf8_decode('Precio Unitario'), 1, 0, 'C', true);
$pdf->Cell(40, 10, utf8_decode('Subtotal'), 1, 1, 'C', true);

$pdf->SetFont('Arial', '', 12);
$pdf->SetFillColor(176, 196, 222); // Azul para los datos de la tabla de productos
while ($stmt->fetch()) {
    $pdf->Cell(60, 10, utf8_decode($nombre_producto), 1, 0, 'L', true);
    $pdf->Cell(30, 10, $cantidad, 1, 0, 'C', true);
    $pdf->Cell(40, 10, number_format($precio_unitario, 2), 1, 0, 'R', true);
    $pdf->Cell(40, 10, number_format($subtotal, 2), 1, 1, 'R', true);
}

$stmt->close();

$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode('Subtotal (sin IVA): $') . number_format($subtotal_sin_iva, 2), 1, 1, 'R');
$pdf->Cell(0, 10, utf8_decode('IVA (16%): $') . number_format($iva, 2), 1, 1, 'R');
$pdf->Cell(0, 10, utf8_decode('Monto Total: $') . number_format($monto, 2), 1, 1, 'R');

$pdf->Ln(20);

// Añadir correo y teléfono de la empresa
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, utf8_decode('Correo de la empresa: Ava_shoes@company.com'), 0, 1, 'C');
$pdf->Cell(0, 10, utf8_decode('Teléfono de la empresa: 010-020-0340'), 0, 1, 'C');

$pdf->Ln(10);

// Añadir razón social y dirección al fondo del documento
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, utf8_decode('Razón Social: AVA SHOES'), 0, 1, 'C');
$pdf->Cell(0, 10, utf8_decode('Dirección: Calle 5 de Mayo 69, Centro, 76000 Santiago de Querétaro, Qro., México'), 0, 1, 'C');

$pdf->Output('I', 'factura_' . $id_venta . '.pdf');
?>
