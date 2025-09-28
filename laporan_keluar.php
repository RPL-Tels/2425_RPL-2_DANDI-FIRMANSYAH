<?php
require('fpdf186/fpdf.php');
require 'function.php'; // Pastikan koneksi database sudah disiapkan

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data barang keluar dari database berdasarkan id
    $query = mysqli_query($conn, "SELECT k.*, s.namabarang FROM keluar k INNER JOIN stock s ON k.idbarang = s.idbarang WHERE k.idkeluar = '$id'");
    $data = mysqli_fetch_array($query);

    if ($data) {
        $tanggal = date('d F Y', strtotime($data['tanggal']));
        $namabarang = $data['namabarang'];
        $qty = $data['qty'];
        $penerima = $data['penerima'];

        // Buat objek FPDF
        $pdf = new FPDF();
        $pdf->AddPage();

        // Tambahkan gambar logo
$pdf->Image('landhep.jpg', 10, 10, 30);

// Set posisi untuk teks di bawah logo
$pdf->SetY(30);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 5, 'PT. LANDHEP REKA KARYA', 0, 1, 'L');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5, 'Machinery & Construction', 0, 1, 'L');
$pdf->Cell(0, 5, 'Jl. Industri Selatan 6A, SFB Blok GG-6H, Kawasan Industri Jababeka II', 0, 1, 'L');
$pdf->Cell(0, 5, 'Phone: 0341-123456, Fax: 0341-654321', 0, 1, 'L');

// Header Tengah (Informasi Surat Jalan)
$pdf->SetY(100); // Move this value higher to push the content upwards
$pdf->SetFont('Arial', '', 10);
$pdf->SetXY(140, 35); // Adjusted Y-coordinate for positioning
$pdf->Cell(60, 5, "Tanggal: $tanggal", 0, 2);
$pdf->Cell(60, 5, 'Kepada Yth,', 0, 2);
$pdf->Cell(60, 5, $penerima, 0, 2);

// Garis horizontal setelah header
$pdf->SetY(50);
$pdf->SetLineWidth(0.5);
$pdf->Line(10, 50, 200, 50);

// Informasi Surat Jalan
$pdf->SetY(55); // Posisi Y setelah garis horizontal
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(50, 7, 'Surat Jalan No. :', 0, 0);
$pdf->Cell(70, 7, '0714/XII/LRK/SJ-24', 0, 1); // Kolom untuk nilai
$pdf->Cell(50, 7, 'No. PO :', 0, 0);
$pdf->Cell(70, 7, '-', 0, 1); // Kolom untuk nilai
$pdf->Cell(50, 7, 'No. SO :', 0, 0);
$pdf->Cell(70, 7, '-', 0, 1); // Kolom untuk nilai

// Catatan sebelum tabel barang
$pdf->Ln(3);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5, 'Note : Bersama ini kami kirimkan barang dengan kendaraan No. Polisi ....... Dengan perincian sebagai berikut :', 0, 1);

// Tabel Barang
$pdf->Ln(5); // Jarak antara informasi dan tabel barang
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(10, 7, 'No', 1, 0, 'C');
$pdf->Cell(80, 7, 'Nama Barang', 1, 0, 'C');
$pdf->Cell(40, 7, 'Jumlah Barang', 1, 0, 'C');
$pdf->Cell(60, 7, 'Keterangan', 1, 1, 'C');

// Isi Data Barang
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(10, 7, '1', 1, 0, 'C');
$pdf->Cell(80, 7, $namabarang, 1, 0);
$pdf->Cell(40, 7, $qty, 1, 0, 'C');
$pdf->Cell(60, 7, 'PREMACH', 1, 1);

// Tambahkan baris kosong untuk data tambahan
for ($i = 2; $i <= 10; $i++) {
    $pdf->Cell(10, 7, $i, 1, 0, 'C');
    $pdf->Cell(80, 7, '', 1, 0);
    $pdf->Cell(40, 7, '', 1, 0, 'C');
    $pdf->Cell(60, 7, '', 1, 1);
}

// Footer
$pdf->Ln(10);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 5, 'Note : Harap diperiksa secara cermat dan teliti', 0, 1);
$pdf->Ln(10);

// Tanda tangan
$left_margin = 15;
$column_width = 45;

$pdf->SetX($left_margin);
$pdf->Cell($column_width, 5, 'Tanda Terima', 0, 0, 'C');
$pdf->Cell($column_width, 5, 'Driver', 0, 0, 'C');
$pdf->Cell($column_width, 5, 'Security', 0, 0, 'C');
$pdf->Cell($column_width, 5, 'Hormat Kami', 0, 1, 'C');

$pdf->Ln(20);

$pdf->SetX($left_margin);
$pdf->Cell($column_width, 5, '_________________', 0, 0, 'C');
$pdf->Cell($column_width, 5, '_________________', 0, 0, 'C');
$pdf->Cell($column_width, 5, '_________________', 0, 0, 'C');
$pdf->Cell($column_width, 5, '_________________', 0, 1, 'C');

// Output PDF
$pdf->Output('I', 'Surat_Jalan.pdf');

    } else {
        echo "Data tidak ditemukan.";
    }
} else {
    echo "ID barang keluar tidak ditemukan.";
}
?>
