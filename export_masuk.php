<?php
require('fpdf186/fpdf.php');
require 'function.php';
require 'cek.php';

class PDF extends FPDF {
    // Header
    function Header() {
        $this->Image('landhep.jpg', 10, 10, 30); 
        $this->SetY(30);
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 5, 'PT. LANDHEP REKA KARYA', 0, 1, 'L');
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 5, 'Machinery & Construction', 0, 1, 'L');
        $this->Cell(0, 5, 'Jl. Industri Selatan 6A, SFB Blok GG-6H, Kawasan Industri Jababeka II', 0, 1, 'L');
        $this->Cell(0, 5, 'Phone: 0341-123456, Fax: 0341-654321', 0, 1, 'L');
        $this->Ln(5);
        $this->SetLineWidth(0.5);
        $this->Line(10, $this->GetY(), 200, $this->GetY());
        $this->Ln(5);
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'DATA REKAPITULASI BARANG MASUK', 0, 1, 'C');
        $this->Ln(2);
        $this->SetFont('Arial', 'B', 12);
        $this->SetFillColor(200, 220, 255);
        $this->Cell(40, 10, 'Waktu', 1, 0, 'C', true);
        $this->Cell(40, 10, 'Nama Barang', 1, 0, 'C', true);
        $this->Cell(30, 10, 'Part Number', 1, 0, 'C', true);
        $this->Cell(30, 10, 'Jumlah', 1, 0, 'C', true);
        $this->Cell(55, 10, 'Pemberi', 1, 1, 'C', true);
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
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'R');
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

$ambilsemuadatastock = mysqli_query($conn, "SELECT * FROM masuk m, stock s WHERE s.idbarang = m.idbarang");
$fill = false; 
$pdf->SetFillColor(230, 240, 255);
while ($data = mysqli_fetch_array($ambilsemuadatastock)) {
    $tanggal = $data['tanggal'];
    $namabarang = $data['namabarang'];
    $deskripsi = $data['deskripsi'];
    $qty = $data['qty'];
    $keterangan = substr($data['keterangan'], 0, 22);

    $pdf->Cell(40, 10, $tanggal, 1, 0, 'C', $fill);
    $pdf->Cell(40, 10, $namabarang, 1, 0, 'C', $fill);
    $pdf->Cell(30, 10, $deskripsi, 1, 0, 'C', $fill);
    $pdf->Cell(30, 10, $qty, 1, 0, 'C', $fill);
    $pdf->Cell(55, 10, $keterangan, 1, 1, 'C', $fill);
    $fill = !$fill;
}

$pdf->Ln(10);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5, 'Warehouse', 0, 1, 'R');
$pdf->Ln(20);
$pdf->Cell(0, 5, '(Umar fendi Albarok)', 0, 1, 'R');

$pdf->Output('I', 'Laporan_Barang_Masuk.pdf');
?>
