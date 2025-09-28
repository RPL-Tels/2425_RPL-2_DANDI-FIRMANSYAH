<?php
require 'function.php';

// Dapetin ID barang
$idbarang = $_GET['id'];

// Get informasi barang
$get = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang = '$idbarang'");
$fetch = mysqli_fetch_assoc($get);

// Set variabel
$namabarang = $fetch['namabarang'];
$deskripsi = $fetch['deskripsi'];
$stock = $fetch['stock'];
$detail = $fetch['detail'];

// Cek gambar
$gambar = $fetch['image'];
if ($gambar == null) {
    $img = '<img class="card-img-top" src="images/no-photo.png" alt="No Photo" style="width:100%;">';
} else {
    $img = '<img class="card-img-top" src="images/' . $gambar . '" alt="Card image" style="width:100%;">';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<title>Detail Barang</title>
<style>
    body {
        background-color: #f8f9fa;
    }
    .container {
        margin-top: 50px;
    }
    .card {
        border-radius: 15px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
    .card-title {
        font-size: 1.5rem;
        font-weight: bold;
        color: #343a40;
    }
    .card-text {
        font-size: 1rem;
        color: #6c757d;
    }
    .btn-custom {
        background-color: #007bff;
        color: white;
        border-radius: 20px;
        padding: 10px 20px;
    }
    .btn-custom:hover {
        background-color: #0056b3;
    }
</style>
</head>
<body>
<div class="container text-center">
    <h3 class="mb-4">Detail Barang</h3>
    <div class="card mx-auto" style="width: 18rem;">
        <?=$img;?>
        <div class="card-body">
            <h4 class="card-title"><?=$namabarang;?></h4>
            <p class="card-text">Part Number: <?=$deskripsi;?></p>
            <p class="card-text">Deskripsi Barang: <?=$detail;?></p>
            <p class="card-text">Stok: <?=$stock;?></p>
            <a href="stok.php" class="btn btn-custom">Kembali</a>
        </div>
    </div>
</div>
</body>
</html>
