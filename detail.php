<?php
require 'function.php';
require 'cek.php';
//dapeting id barang
$idbarang = $_GET['id'];//
//get informasi barang
$get=mysqli_query($conn, "select * from stock where idbarang= '$idbarang'");
$fetch=mysqli_fetch_assoc($get);
//set variabel
$namabarang = $fetch['namabarang'];
$deskripsi = $fetch['deskripsi'];
$stock = $fetch['stock'];
 //cek gambar
 $gambar = $fetch['image'];//ambil gambar
 if($gambar==null){
     //jika tidak ada 
     $img = 'No Photo';
 }else{
     //jika ada
     $img = '<img src="images/' . $gambar . '"class="zoomable">';
 }

 //genarator Qr
 $urlview = 'https://localhost/inventory/view.php?id=' .$idbarang;
 $qrcode ='https://quickchart.io/qr?text='.$urlview.'&size=200';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title> Detail Barang</title>
        <link rel="shortcut icon" href="Landhep.JPG" type="image/x-icon" />
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
        <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    </head>
    <style>
        .zoomable{
            width: 150px;
           height: 150px; /* Mengatur ukuran gambar barang */
        }
        .zoomable:hover{
            transform:scale(1.5)
            /* transition: 0.3s ease; */
        }

        .qrcode {
            width: 150px;
            height: 150px; /* Mengatur ukuran QR Code agar sama dengan gambar barang */
        }
    </style>
    <body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark" style="background-color: #006400;">
            <!-- Navbar Brand-->
            <img src="Landhep.JPG" width="100" height="40" class="me-2">
            <a class="navbar-brand ps-3">Landhep Reka Karya</a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
        </nav>
        <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <div class="sb-sidenav-menu-heading">MAIN NAVIGATION</div>

                <a class="nav-link <?= ($current_page == 'index.php') ? 'active' : '' ?>" href="index.php">
                    <div class="sb-nav-link-icon"><i class="fa-solid fa-house"></i></div>
                    Dashboard
                </a>

                <a class="nav-link <?= ($current_page == 'chart.php') ? 'active' : '' ?>" href="chart.php">
                    <div class="sb-nav-link-icon"><i class="fa-solid fa-chart-line"></i></div>
                    Chart
                </a>

                <div class="sb-sidenav-menu-heading">Barang</div>

                <a class="nav-link <?= ($current_page == 'stok.php') ? 'active' : '' ?>" href="stok.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                    Stock Barang
                </a>

                <a class="nav-link <?= ($current_page == 'masuk.php') ? 'active' : '' ?>" href="masuk.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-arrow-down"></i></div>
                    Barang Masuk
                </a>

                <a class="nav-link <?= ($current_page == 'keluar.php') ? 'active' : '' ?>" href="keluar.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-arrow-up"></i></div>
                    Barang Keluar
                </a>

                <div class="sb-sidenav-menu-heading">SETTINGS</div>

                <a class="nav-link <?= ($current_page == 'admin.php') ? 'active' : '' ?>" href="admin.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-user-cog"></i></div>
                    Kelola Admin
                </a>

                <div class="sb-sidenav-menu-heading">OPTIONS</div>

                <a class="nav-link <?= ($current_page == 'logout.php') ? 'active' : '' ?>" href="logout.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-sign-out-alt"></i></div>
                    Logout
                </a>
            </div>
        </div>
    </nav>
</div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Detail Barang</h1>
                        
                        <div class="card mb-4 mt-4">
                            <div class="card-header">
                            <h2><?=$namabarang;?></h2>
                            <?=$img;?>
                            <img src="<?=$qrcode;?>" alt="QR Code" class="qrcode"/>
                            </div>
                            <div class="card-body">

                            <div class="row">
                                <div class="col-md-3">Deskripsi:</div>
                                    <div class="col-md-9"><?=$deskripsi;?></div>
                            </div>

                            <div class="row">
                                <div class="col-md-3">Stock:</div>
                                    <div class="col-md-9"><?=$stock;?></div>
                            </div>


                            <h3>Barang Masuk</h3>
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Pengirim</th>
                                            <th>Quantity</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php

                                    $ambildatamasuk = mysqli_query($conn, "SELECT * FROM masuk WHERE idbarang='$idbarang'");
                                    $i = 1;

                                    while($fetch =mysqli_fetch_array($ambildatamasuk)){
                                    $tanggal = $fetch['tanggal'];
                                    $keterangan = $fetch['keterangan'];
                                    $qty = $fetch['qty'];
                                        
                                    ?>
                                        <tr>
                                            <td><?=$i++;?></td>
                                            <td><?=$tanggal;?></td>
                                            <td><?=$keterangan;?></td>
                                            <td><?=$qty;?></td>
                                        </tr>
                                    <?php
                                    };

                                    ?>
                                    </tbody>
                                </table>
                                <!-- Barang Keluar -->
<br><h3>Barang Keluar</h3>
<div class="table-responsive">
    <table class="table table-hover table-bordered" id="datatablesSimple">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Penerima</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $ambildatakeluar = mysqli_query($conn, "SELECT * FROM keluar k JOIN stock s ON s.idbarang = k.idbarang WHERE k.idbarang='$idbarang'");
            while($data=mysqli_fetch_array($ambildatakeluar)){
                $tanggal = $data['tanggal'];
                $namabarang = $data['namabarang'];
                $qty = $data['qty'];
                $penerima = $data['penerima'];
            ?>
            <tr>
                <td><?=$tanggal;?></td>
                <td><?=$namabarang;?></td>
                <td><?=$qty;?></td>
                <td><?=$penerima;?></td>
            </tr>
            <?php
            };
            ?>
        </tbody>
    </table>
</div>
                            </div>
                        </div>
                    </div>
                </main>
                  <footer class="py-4 bg-light mt-auto">
                        <div class="container-fluid px-4">
                            <div class="d-flex align-items-center justify-content-between small">
                                <div class="text-muted">Copyright &copy; Your Website 2023</div>
                                <div>
                                    <a href="#">Privacy Policy</a>
                                    &middot;
                                    <a href="#">Terms &amp; Conditions</a>
                                </div>
                            </div>
                        </div>
                    </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
    </body>
</div>
</html>
