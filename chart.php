<?php
require 'function.php';
require 'cek.php';
$current_page = basename($_SERVER['PHP_SELF']);

// Data Stok Barang
$stokbarang = mysqli_query($conn, "SELECT * FROM stock");
$namabarang = [];
$jumlahstok = [];

while ($row = mysqli_fetch_array($stokbarang)) {
    $namabarang[] = $row['namabarang'];
    $jumlahstok[] = $row['stock'];
}

// Barang Masuk per Bulan
$bulanMasuk = [];
$jumlahMasuk = [];
$queryMasuk = mysqli_query($conn, "
    SELECT DATE_FORMAT(tanggal, '%M %Y') as bulan, SUM(qty) as total 
    FROM masuk 
    GROUP BY YEAR(tanggal), MONTH(tanggal)
    ORDER BY tanggal
");
while ($row = mysqli_fetch_array($queryMasuk)) {
    $bulanMasuk[] = $row['bulan'];
    $jumlahMasuk[] = $row['total'];
}

// Barang Keluar per Bulan
$bulanKeluar = [];
$jumlahKeluar = [];
$queryKeluar = mysqli_query($conn, "
    SELECT DATE_FORMAT(tanggal, '%M %Y') as bulan, SUM(qty) as total 
    FROM keluar 
    GROUP BY YEAR(tanggal), MONTH(tanggal)
    ORDER BY tanggal
");
while ($row = mysqli_fetch_array($queryKeluar)) {
    $bulanKeluar[] = $row['bulan'];
    $jumlahKeluar[] = $row['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Chart Stok Barang</title>
    <link rel="shortcut icon" href="Landhep.JPG" type="image/x-icon" />
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<style>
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
    <img src="Landhep.JPG" width="100" height="40" class="me-2">
    <a class="navbar-brand ps-3" href="index.php">Landhep Reka Karya</a>
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle"><i class="fas fa-bars"></i></button>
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
                <h1 class="mt-4">Grafik Data Barang</h1>

                <!-- Chart Stok Barang -->
                <div class="card mt-4 mb-4">
                    <div class="card-header"><h4>Stok Barang</h4></div>
                    <div class="card-body"><canvas id="stokChart"></canvas></div>
                </div>

                <!-- Chart Barang Masuk -->
                <div class="card mt-4 mb-4">
                    <div class="card-header"><h4>Barang Masuk per Bulan</h4></div>
                    <div class="card-body"><canvas id="masukChart"></canvas></div>
                </div>

                <!-- Chart Barang Keluar -->
                <div class="card mt-4 mb-4">
                    <div class="card-header"><h4>Barang Keluar per Bulan</h4></div>
                    <div class="card-body"><canvas id="keluarChart"></canvas></div>
                </div>
            </div>
        </main>

        <footer class="py-4 bg-light mt-auto">
            <div class="container-fluid px-4">
                <div class="d-flex align-items-center justify-content-between small">
                    <div class="text-muted">Copyright &copy; Landhep Reka Karya 2025</div>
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

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const namabarang = <?= json_encode($namabarang); ?>;
    const jumlahstok = <?= json_encode($jumlahstok); ?>;
    const bulanMasuk = <?= json_encode($bulanMasuk); ?>;
    const jumlahMasuk = <?= json_encode($jumlahMasuk); ?>;
    const bulanKeluar = <?= json_encode($bulanKeluar); ?>;
    const jumlahKeluar = <?= json_encode($jumlahKeluar); ?>;

    const warnaDasar = [
        'rgba(255, 99, 132, 0.6)', 'rgba(54, 162, 235, 0.6)',
        'rgba(255, 206, 86, 0.6)', 'rgba(75, 192, 192, 0.6)',
        'rgba(153, 102, 255, 0.6)', 'rgba(9, 9, 8, 0.6)',
        'rgba(199, 199, 199, 0.6)', 'rgba(255, 99, 255, 0.6)',
        'rgba(0, 200, 83, 0.6)', 'rgba(0, 172, 193, 0.6)',
        'rgba(255, 138, 101, 0.6)',  'rgba(121, 85, 72, 0.6)',  
        'rgba(100, 181, 246, 0.6)',  'rgba(174, 213, 129, 0.6)',  
        'rgba(240, 98, 146, 0.6)'  
    ];

    // Chart Stok
    new Chart(document.getElementById('stokChart'), {
        type: 'bar',
        data: {
            labels: namabarang,
            datasets: [{
                label: 'Jumlah Stok',
                data: jumlahstok,
                backgroundColor: warnaDasar,
                borderColor: warnaDasar.map(w => w.replace('0.6', '1')),
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true },
                x: { title: { display: true, text: 'Nama Barang' } }
            }
        }
    });

    // Chart Masuk
    new Chart(document.getElementById('masukChart'), {
        type: 'line',
        data: {
            labels: bulanMasuk,
            datasets: [{
                label: 'Total Barang Masuk',
                data: jumlahMasuk,
                fill: true,
                backgroundColor: 'rgba(54, 162, 235, 0.3)',
                borderColor: 'rgba(54, 162, 235, 1)',
                tension: 0.4,
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true },
                x: { title: { display: true, text: 'Bulan' } }
            }
        }
    });

    // Chart Keluar
    new Chart(document.getElementById('keluarChart'), {
        type: 'line',
        data: {
            labels: bulanKeluar,
            datasets: [{
                label: 'Total Barang Keluar',
                data: jumlahKeluar,
                fill: true,
                backgroundColor: 'rgba(255, 99, 132, 0.3)',
                borderColor: 'rgba(255, 99, 132, 1)',
                tension: 0.4,
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true },
                x: { title: { display: true, text: 'Bulan' } }
            }
        }
    });
</script>
</body>
</html>
