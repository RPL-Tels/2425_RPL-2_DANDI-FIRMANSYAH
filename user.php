<?php
require 'function.php';
require 'cek.php';
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Dashboard</title>
    <link href="css/styles.css" rel="stylesheet" />
    <link rel="shortcut icon" href="Landhep.JPG" type="image/x-icon" />
    <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/js/all.min.js" crossorigin="anonymous"></script>
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

</head>
<style>
    .angka-display {
        font-size: 24px; /* Ukuran font */
        font-weight: bold; /* Tebal */
        text-align: center; /* Pusatkan */
    }
    .nav-link.active {
        background-color: #28a745; /* Hijau */
        color: white !important;
        }
        .nav-link.active i {
            color: white;
        }
</style>

<body class="sb-nav-fixed">
<nav class="sb-topnav navbar navbar-expand navbar-dark" style="background-color: #006400;">
        <!-- Navbar Brand -->
        <img src="Landhep.JPG" width="100" height="40" class="me-2" style="margin-left:15px;">
        <a class="navbar-brand ps-3" href="dashboard.php">Landhep Reka Karya</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                    <div class="sb-sidenav-menu-heading">MAIN NAVIGATION</div>
                    <a class="nav-link <?= ($current_page == 'user.php') ? 'active' : '' ?>" href="user.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-house"></i></div>
                        Dashboard
                      </a>
                    <a class="nav-link <?= ($current_page == 'stok_user.php') ? 'active' : '' ?>" href="stok_user.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                        Stock Barang
                      </a>
                            <div class="sb-sidenav-menu-heading">SETTINGS</div>
                    <a class="nav-link <?= ($current_page == 'admin_user.php') ? 'active' : '' ?>" href="admin_user.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-user-cog"></i></div>
                        Kelola User
                        </a>
                            <div class="sb-sidenav-menu-heading">OPTIONS</div>
                            <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                           </a>
                    </div>
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid">
                    <h1 class="mt-4">Dashboard</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Selamat datang user!. Di website inventory Landhep Reka Karya.</li>
                    </ol>
                    <div class="row">
                        <!-- Stok Barang -->
                         <?php

                        $stokjumlah = mysqli_query($conn, "SELECT * FROM `stock`");

                         ?>

            <div class="col-xl-3 col-md-6">
            <div class="card text-white bg-info mb-4">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-0">Cetak Laporan</p>
                    </div>
                    <i class="fas fa-print fa-4x opacity-25"></i>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="cetak_laporan.php">More info</a>
                    <i class="fas fa-info-circle"></i>
                </div>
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
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
</body>
</html>