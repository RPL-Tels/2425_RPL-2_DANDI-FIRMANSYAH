<?php
require('fpdf186/fpdf.php');
require 'function.php';
require 'cek.php';

class PDF extends FPDF {
    // Header
    function Header() {
        // Set posisi untuk teks di bawah logo
        $this->Image('landhep.jpg', 10, 10, 30); 
        $this->SetY(30);
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 5, 'PT. LANDHEP REKA KARYA', 0, 1, 'L');
        
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 5, 'Machinery & Construction', 0, 1, 'L');
        $this->Cell(0, 5, 'Jl. Industri Selatan 6A, SFB Blok GG-6H, Kawasan Industri Jababeka II', 0, 1, 'L');
        $this->Cell(0, 5, 'Phone: 0341-123456, Fax: 0341-654321', 0, 1, 'L');

        // Add horizontal line
        $this->Ln(5);
        $this->SetLineWidth(0.5);
        $this->Line(10, $this->GetY(), 200, $this->GetY());
        $this->Ln(5);

        // Title
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 10, 'DATA REKAPITULASI STOK BARANG', 0, 1, 'C');

        $this->Ln(2); // Line break

        // Table header
        $this->SetFont('Arial', 'B', 10);
        $this->SetFillColor(200, 220, 255);
        $this->Cell(10, 10, 'No', 1, 0, 'C', true);
        $this->Cell(60, 10, 'Nama Barang', 1, 0, 'C', true);
        $this->Cell(100, 10, 'Part Number', 1, 0, 'C', true);
        $this->Cell(20, 10, 'Stok', 1, 1, 'C', true);
    }

    // Footer
 function Footer() {
    // Add horizontal line
    $this->SetY(-20);
    $this->SetLineWidth(0.5);
    $this->Line(10, $this->GetY(), 200, $this->GetY());
    
    // Set posisi teks
    $this->SetY(-15);
    $this->SetFont('Arial', 'I', 8);

    // "Warehouse" di sebelah kiri
    $this->Cell(0, 10, 'Warehouse', 0, 0, 'L');
    
    // Page X/X di sebelah kanan
    $this->Cell(0, 10, 'Page ' . $this->PageNo() . '', 0, 0, 'R');
}
}

// Instantiation of inherited class
$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

$ambilsemuadatastock = mysqli_query($conn, "SELECT * FROM stock");
$i = 1;

while ($data = mysqli_fetch_array($ambilsemuadatastock)) {
    $namabarang = $data['namabarang'];
    $deskripsi = $data['deskripsi'];
    $stock = $data['stock'];

    // Add data to table
    $pdf->Cell(10, 10, $i++, 1, 0, 'C');
    $pdf->Cell(60, 10, $namabarang, 1, 0,'C');
    $pdf->Cell(100, 10, $deskripsi, 1, 0, 'C');
    $pdf->Cell(20, 10, $stock, 1, 1, 'C');
}

// Add signature
$pdf->Ln(10);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5, 'Warehouse', 0, 1, 'R');
$pdf->Ln(20);
$pdf->Cell(0, 5, '(Umar fendi Albarok)', 0, 1, 'R');

// Output the PDF
$pdf->Output('I', 'Laporan_Stock_Barang.pdf');
?>
