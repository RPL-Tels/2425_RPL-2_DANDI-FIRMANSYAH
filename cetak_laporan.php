<?php
require('fpdf186/fpdf.php');
require 'function.php';
require 'cek.php';



// Fungsi untuk format bulan ke bahasa Indonesia
function formatBulanIndonesia($bulan) {
    $bulanIndonesia = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
        '04' => 'April', '05' => 'Mei', '06' => 'Juni',
        '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
        '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
    ];
    return $bulanIndonesia[$bulan] ?? $bulan;
}

class PDF extends FPDF {
    private $bulanIndo;

    public function setBulan($bulanIndo) {
        $this->bulanIndo = $bulanIndo;
    }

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

        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 4, 'DATA REKAPITULASI STOK BARANG', 0, 1, 'C');
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(0, 7, 'Bulan ' . $this->bulanIndo, 0, 1, 'C');
        $this->Ln(4);

        $this->SetFont('Arial', 'B', 10);
        $this->SetFillColor(200, 220, 255);
        $this->Cell(10, 10, 'No', 1, 0, 'C', true);
        $this->Cell(60, 10, 'Nama Barang', 1, 0, 'C', true);
        $this->Cell(75, 10, 'Deskripsi', 1, 0, 'C', true);
        $this->Cell(45, 10, 'Stok', 1, 1, 'C', true);
    }

    function Footer() {
        $this->SetY(-20);
        $this->SetLineWidth(0.5);
        $this->Line(10, $this->GetY(), 200, $this->GetY());
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Warehouse', 0, 0, 'L');
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '', 0, 0, 'R');
    }
}

$bulan = date('m');
$bulanIndo = formatBulanIndonesia(date('m')); // Ambil bulan saat ini dalam format Indonesia
$pdf = new PDF();
$pdf->setBulan($bulanIndo); // Set bulan ke PDF
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

// Query untuk semua data stok
$query = "SELECT * FROM stock where bulan='$bulan' ORDER BY bulan ASC";
$ambilsemuadatastock = mysqli_query($conn, $query);

if (!$ambilsemuadatastock) {
    die('Query gagal: ' . mysqli_error($conn));
}

if (mysqli_num_rows($ambilsemuadatastock) > 0) {
    $i = 1;
    while ($data = mysqli_fetch_array($ambilsemuadatastock)) {
        $namabarang = $data['namabarang'];
        $deskripsi = $data['deskripsi'];
        $stock = $data['stock'];
        $bulanIndo = formatBulanIndonesia(date('m', strtotime($data['bulan'])));

        $pdf->Cell(10, 10, $i++, 1, 0, 'C');
        $pdf->Cell(60, 10, utf8_decode($namabarang), 1, 0, 'C');
        $pdf->Cell(75, 10, utf8_decode($deskripsi), 1, 0, 'C');
        $pdf->Cell(45, 10, $stock, 1, 1, 'C');
    }
} else {
    $pdf->Cell(190, 10, 'Tidak ada data stok barang.', 1, 1, 'C');
}

$pdf->Ln(10);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5, 'Warehouse', 0, 1, 'R');
$pdf->Ln(20);
$pdf->Cell(0, 5, '(Umar Fendi Albarok)', 0, 1, 'R');

$pdf->Output('I', 'Laporan_Stock_Barang.pdf');
?>
