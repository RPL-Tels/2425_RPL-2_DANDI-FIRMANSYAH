<?php
require('fpdf186/fpdf.php');
require 'function.php'; // Pastikan koneksi database sudah disiapkan

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data barang dari database berdasarkan id
    $query = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang = '$id'");
    $data = mysqli_fetch_array($query);

    $namabarang = $data['namabarang'];
    $stock = $data['stock'];

    // Buat objek FPDF
    $pdf = new FPDF();
    $pdf->AddPage();

    // Header Kiri
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetXY(10, 10);
    $pdf->Cell(60, 7, 'PT. LANDHEP REKA KARYA', 0, 2);
    $pdf->SetFont('Arial', '', 8);
    $pdf->Cell(60, 5, 'Machinery & Construction', 0, 2);
    $pdf->Cell(60, 5, 'Jl. Perusahaan No. 10', 0, 2);
    $pdf->Cell(60, 5, 'Malang - Indonesia', 0, 2);
    $pdf->Cell(60, 5, 'Telp: (0341) 123456', 0, 2);
    $pdf->Ln(5);
   

    // Header Tengah
    $pdf->SetXY(80, 10);
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(50, 7, 'SURAT JALAN', 0, 2, 'C');
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(50, 5, 'No: 0674/XII/LRK/53-24', 0, 2, 'C');
    $pdf->Cell(50, 5, 'Tanggal: 10 Desember 2024', 0, 2, 'C');

    // Header Kanan
    $pdf->SetXY(140, 10);
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(60, 5, 'Kepada Yth,', 0, 2);
    $pdf->Cell(60, 5, 'PT. MUSTAM KARYA MANDIRI', 0, 2);

    // Tabel Barang
    $pdf->Ln(20);
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(10, 7, 'No', 1, 0, 'C');
    $pdf->Cell(120, 7, 'Nama Barang', 1, 0, 'C');
    $pdf->Cell(30, 7, 'Jumlah Barang', 1, 0, 'C');
    $pdf->Cell(30, 7, 'Keterangan', 1, 1, 'C');

    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(10, 7, '1', 1, 0, 'C');
    $pdf->Cell(120, 7, $namabarang, 1, 0);
    $pdf->Cell(30, 7, $stock, 1, 0, 'C');
    $pdf->Cell(30, 7, 'FINISH', 1, 1);

    // Tambahkan baris kosong untuk data tambahan
    for ($i = 2; $i <= 10; $i++) {
        $pdf->Cell(10, 7, $i, 1, 0, 'C');
        $pdf->Cell(120, 7, '', 1, 0);
        $pdf->Cell(30, 7, '', 1, 0, 'C');
        $pdf->Cell(30, 7, '', 1, 1);
    }

    // Footer
    $pdf->Ln(10);
    $pdf->SetFont('Arial', '', 8);
    $pdf->Cell(190, 5, 'PERHATIAN:', 0, 1);
    $pdf->Cell(190, 5, '1. Surat Jalan ini merupakan bukti resmi penerimaan barang.', 0, 1);
    $pdf->Cell(190, 5, '2. Surat Jalan ini bukan bukti penjualan.', 0, 1);
    $pdf->Cell(190, 5, '3. Surat Jalan ini akan dilengkapi Invoice sebagai bukti penjualan.', 0, 1);
    $pdf->Ln(10);
    $pdf->Cell(60, 5, 'Penerima / Pembeli', 0, 0, 'C');
    $pdf->Cell(60, 5, 'Bagian Pengiriman', 0, 0, 'C');
    $pdf->Cell(60, 5, 'Petugas Gudang', 0, 1, 'C');
    $pdf->Ln(20);
    $pdf->Cell(60, 5, '_________________', 0, 0, 'C');
    $pdf->Cell(60, 5, '_________________', 0, 0, 'C');
    $pdf->Cell(60, 5, '_________________', 0, 1, 'C');

    // Output PDF
    $pdf->Output('I', 'Surat_Jalan.pdf');
} else {
    echo "ID barang tidak ditemukan.";
}
?>
