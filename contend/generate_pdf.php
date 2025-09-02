<?php
require __DIR__ . '/../vendor/autoload.php';

use Fpdf\Fpdf;

$host = 'localhost';
$db = 'integradora';
$user = 'root';
$pass = '';

// Conectar a la base de datos
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Consultar datos de la base de datos
$sql = "SELECT * FROM usuario";
$result = $conn->query($sql);

// Crear una instancia de FPDF
$pdf = new Fpdf(); // Aquí se usa "Fpdf()" porque estamos usando "use Fpdf\Fpdf" arriba

$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);

// Títulos de las columnas
$pdf->Cell(40, 10, 'ID', 1);
$pdf->Cell(40, 10, 'Nombre', 1);
$pdf->Cell(40, 10, 'Apellido', 1);
$pdf->Ln();

// Agregar datos al PDF
while ($row = $result->fetch_assoc()) {
    $pdf->Cell(40, 10, $row['id'], 1);
    $pdf->Cell(40, 10, $row['nombre'], 1);
    $pdf->Cell(40, 10, $row['apellido'], 1);
    $pdf->Ln();
}

// Salida del PDF (guardar en un archivo)
$pdf->Output('D', 'usuarios.pdf');

// Cerrar conexión a la base de datos
$conn->close();
?>
