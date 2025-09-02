<?php
require('assets/php/fpdf.php');

class PDF extends FPDF
{
    // Cabecera de página
    function Header()
    {
        // Logo
        $this->Image('assets/img/AVA.png', 10, 8, 33);
        // Arial bold 15
        $this->SetFont('Arial', 'B', 15);
        // Mover a la derecha
        $this->Cell(80);
        // Título
        $this->Cell(30, 10, 'Factura', 1, 0, 'C');
        // Salto de línea
        $this->Ln(20);
    }

    // Pie de página
    function Footer()
    {
        // Posición: a 1,5 cm del final
        $this->SetY(-15);
        // Arial italic 8
        $this->SetFont('Arial', 'I', 8);
        // Número de página
        $this->Cell(0, 10, 'Página ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }

    // Tabla de la factura
    function CreateInvoice()
    {
        // Datos de la factura
        $invoice_data = array(
            array('Producto A', 2, 10.00, 20.00),
            array('Producto B', 1, 15.00, 15.00),
            array('Producto C', 3, 8.00, 24.00),
            array('Producto D', 1, 20.00, 20.00)
        );

        // Cabecera de la tabla
        $header = array('Concepto', 'Cantidad', 'Precio Unit.', 'Importe');

        // Anchuras de columnas
        $w = array(40, 30, 30, 40);

        // Cabecera
        $this->SetFont('Arial', 'B', 10);
        for ($i = 0; $i < count($header); $i++)
            $this->Cell($w[$i], 7, $header[$i], 1, 0, 'C');
        $this->Ln();

        // Datos
        $this->SetFont('Arial', '', 10);
        $total = 0;
        foreach ($invoice_data as $row) {
            $this->Cell($w[0], 6, $row[0], 'LR');
            $this->Cell($w[1], 6, $row[1], 'LR', 0, 'R');
            $this->Cell($w[2], 6, number_format($row[2], 2), 'LR', 0, 'R');
            $this->Cell($w[3], 6, number_format($row[3], 2), 'LR', 0, 'R');
            $this->Ln();
            $total += $row[3];
        }

        // Línea de cierre
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(array_sum($w), 0, '', 'T');
        $this->Ln(10);

        // Total
        $this->Cell(0, 6, 'Total: $' . number_format($total, 2), 0, 0, 'R');
    }
}

// Creación del objeto de la clase heredada
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->CreateInvoice();
$pdf->Output('factura.pdf', 'D');
?>
