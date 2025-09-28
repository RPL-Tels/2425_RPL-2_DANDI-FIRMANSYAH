<?php
session_start();
$conn = mysqli_connect("localhost","root","","stockbarang");

// Menambah barang baru
if (isset($_POST['addnewbarang'])) {
    $namabarang = $_POST['namabarang'];
    $deskripsi = $_POST['deskripsi'];
    $stock = $_POST['stock'];
    $bulan = date('m'); // Ambil bulan dan tahun saat ini

    // Cek apakah file diunggah
    if ($_FILES['file']['name'] != '') { 
        $allowed_extension = array('png', 'jpg');
        $nama = $_FILES['file']['name'];
        $dot = explode('.', $nama);
        $ekstensi = strtolower(end($dot));
        $ukuran = $_FILES['file']['size'];
        $file_tmp = $_FILES['file']['tmp_name'];

        $image = md5(uniqid($nama, true)) . time() . '.' . $ekstensi; 

        if (in_array($ekstensi, $allowed_extension) === true) {
            if ($ukuran < 15000000) {
                move_uploaded_file($file_tmp, 'images/' . $image);
            } else {
                echo '<script>alert("Ukuran file terlalu besar.");</script>';
                header('Location: stok.php');
                exit;
            }
        } else {
            echo '<script>alert("Format file tidak valid, harus PNG/JPG.");</script>';
            header('Location: stok.php');
            exit;
        }
    } else {
        $image = 'default.jpg';
    }

    // Query untuk menambah barang
    $addtotable = mysqli_query($conn, "INSERT INTO stock (namabarang, deskripsi, stock, image, bulan) VALUES ('$namabarang', '$deskripsi', '$stock', '$image', '$bulan')");

    if ($addtotable) {
        header('Location: stok.php');
    } else {
        echo '<script>alert("Gagal menambah barang.");</script>';
        header('Location: stok.php');
    }
}


//barang masukn
if (isset($_POST['barangmasuk'])) {
    $barangnya = $_POST['barangnya'];
    $penerima = $_POST['penerima'];
    $qty = $_POST['qty'];

    $cekstocksekarang = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang='$barangnya'");
    $ambildatanya = mysqli_fetch_array($cekstocksekarang);

    $stocksekarang = $ambildatanya['stock'];
    $tambahkanstocksekarangdenganquantity = $stocksekarang + $qty;

    $addtomasuk = mysqli_query($conn, "INSERT INTO masuk (idbarang, keterangan, qty) VALUES('$barangnya', '$penerima', '$qty')");
    $updatesstockmasuk = mysqli_query($conn, "UPDATE stock SET stock='$tambahkanstocksekarangdenganquantity' WHERE idbarang='$barangnya'");

    if ($addtomasuk && $updatesstockmasuk) {
        header('Location: masuk.php');
    } else {
        echo 'Gagal';
        header('Location: masuk.php');
    }
}

if (isset($_POST['addbarangkeluar'])) {
    $barangnya = $_POST['barangnya'];
    $penerima = $_POST['penerima'];
    $qty = $_POST['qty'];

    $cekstocksekarang = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang='$barangnya'");
    $ambildatanya = mysqli_fetch_array($cekstocksekarang);

    $stocksekarang = $ambildatanya['stock'];

    if ($stocksekarang >= $qty) {
        $tambahkanstocksekarangdenganquantity = $stocksekarang - $qty;

        if ($tambahkanstocksekarangdenganquantity >= 0) {
            $addtokeluar = mysqli_query($conn, "INSERT INTO keluar (idbarang, penerima, qty) VALUES ('$barangnya', '$penerima', '$qty')");
            $updatesstockmasuk = mysqli_query($conn, "UPDATE stock SET stock='$tambahkanstocksekarangdenganquantity' WHERE idbarang='$barangnya'");

            if ($addtokeluar && $updatesstockmasuk) {
                header('Location: keluar.php');
            } else {
                echo 'Gagal menambah data barang keluar.';
                header('Location: keluar.php');
            }
        } else {
            // Kalau stock tidak cukup
            echo '
            <script>
                alert("Stock saat ini tidak mencukupi.");
                window.location.href="keluar.php";
            </script>
            ';
        }
    } else {
        // Jika jumlah barang keluar melebihi stock yang ada
        echo '
        <script>
            alert("Jumlah barang keluar melebihi stock yang ada.");
            window.location.href="keluar.php";
        </script>
        ';
    }
}

// Update info barang
if (isset($_POST['updatebarang'])) {
    $idb = $_POST['idb'];
    $namabarang = $_POST['namabarang'];
    $deskripsi = $_POST['deskripsi'];

    //soal gambar
    $allowed_extension = array('png', 'jpg');
    $nama = $_FILES['file']['name'];// ngambil nama file
    $dot = explode('.', $nama);
    $ekstensi = strtolower(end($dot)); //mengambil ekstensi file
    $ukuran = $_FILES['file']['size']; //ukuran file
    $file_tmp = $_FILES['file']['tmp_name']; //lokasi file

     //penamaan file enkripsi
     $image = md5(uniqid($nama,true)) . time(). '.'.$ekstensi; //menggabungkan nama file yg dienksripsi dgn ekstensinya

   if($ukuran==0){
    //jika tidak ingin upload 
    $update = mysqli_query($conn, "UPDATE stock SET namabarang='$namabarang', deskripsi='$deskripsi' WHERE idbarang='$idb'");
    if ($update) {
        header('Location: stok.php');
    } else {
        echo 'Gagal';
        header('Location: stok.php');
    }
   }else{
    //jika ingin
    move_uploaded_file($file_tmp, 'images/'. $image);
        $update = mysqli_query($conn, "UPDATE stock SET namabarang='$namabarang', deskripsi='$deskripsi', image= '$image' WHERE idbarang='$idb'");
        if ($update) {
            header('Location: stok.php');
        } else {
            echo 'Gagal';
            header('Location: stok.php');
        }
   }
}

// Menghapus Barang
if(isset($_POST['hapusbarang'])){
    $idb = $_POST['idb'];

    $gambar = mysqli_query($conn, "select * from stock where idbarang='$idb'");
    $get = mysqli_fetch_array($gambar);
    $img = 'images/'.$get['image'];
    unlink($img);

    $hapus = mysqli_query($conn, "delete from stock where idbarang='$idb'");
    if ($hapus) {
        header('Location: stok.php');
    } else {
        echo 'Gagal';
        header('Location: stok.php');
    }
}


// Mengubah data barang masuk
if (isset($_POST['updatebarangmasuk'])) {
    $idb = $_POST['idb'];
    $idm = $_POST['idm'];
    $deskripsi = $_POST['keterangan'];
    $qty = $_POST['qty'];

    // Ambil data stock sekarang
    $lihatstock = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang='$idb'");
    $stocknya = mysqli_fetch_array($lihatstock);
    $stockskrg = $stocknya['stock'];

    // Ambil qty sekarang dari tabel masuk
    $qtyskrg_query = mysqli_query($conn, "SELECT qty FROM masuk WHERE idmasuk='$idm'");
    $qtynya = mysqli_fetch_array($qtyskrg_query);
    $qtyskrg = $qtynya['qty'];

    // Cek perbedaan qty
    if($qty > $qtyskrg){
        $selisih = $qty - $qtyskrg;
        $newstock = $stockskrg + $selisih;
    } else {
        $selisih = $qtyskrg - $qty;
        $newstock = $stockskrg - $selisih;
    }

    // Update stock dan barang masuk
    $updatestock = mysqli_query($conn, "UPDATE stock SET stock='$newstock' WHERE idbarang='$idb'");
    $updatebarangmasuk = mysqli_query($conn, "UPDATE masuk SET qty='$qty', keterangan='$deskripsi' WHERE idmasuk='$idm'");

    // Cek keberhasilan update
    if($updatestock && $updatebarangmasuk){
        header('Location: masuk.php');
    } else {
        echo 'Gagal: ' . mysqli_error($conn);
        header('Location: masuk.php');
    }
}


if(isset($_POST['hapusbarangmasuk'])){
    $idb = $_POST['idb']; // ID barang
    $qty = $_POST['kty']; // Jumlah barang
    $idm = $_POST['idm']; // ID masuk

    // Ambil data stock barang
    $getdatastock = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang='$idb'");
    $data = mysqli_fetch_array($getdatastock);
    $stock = $data['stock'];

    // Kurangi stock barang
    $selisih = $stock - $qty;

    // Update jumlah stock barang
    if ($selisih <= 0) {
        // Jika stock habis, hapus barang dari tabel stock
        $hapusStock = mysqli_query($conn, "DELETE FROM stock WHERE idbarang='$idb'");
    } else {
        // Jika masih ada stock, update jumlahnya
        $updateStock = mysqli_query($conn, "UPDATE stock SET stock='$selisih' WHERE idbarang='$idb'");
    }

    // Hapus data dari tabel masuk
    $hapusData = mysqli_query($conn, "DELETE FROM masuk WHERE idmasuk='$idm'");

    // Cek keberhasilan operasi
    if (($selisih <= 0 && $hapusStock) || ($selisih > 0 && $updateStock) && $hapusData) {
        header('Location: masuk.php?status=success');
    } else {
        header('Location: masuk.php?status=error');
    }
}


 // Mengubah data barang keluar
if (isset($_POST['updatebarangkeluar'])) {
    $idb = $_POST['idb'];
    $idk = $_POST['idk'];
    $penerima = $_POST['penerima'];
    $qty = $_POST['qty'];

    // Ambil data stok sekarang
    $lihatstock = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang='$idb'");
    $stocknya = mysqli_fetch_array($lihatstock);
    $stockskrg = $stocknya['stock'];

    // Ambil qty sekarang dari tabel keluar
    $qtyskrg_query = mysqli_query($conn, "SELECT qty FROM keluar WHERE idkeluar='$idk'");
    $qtynya = mysqli_fetch_array($qtyskrg_query);
    $qtyskrg = $qtynya['qty'];

    // Cek jika qty baru lebih besar dari qty lama
    if($qty > $qtyskrg){
        $selisih = $qty - $qtyskrg;
        $kurangin = $stockskrg - $selisih;
        $kuranginstocknya = mysqli_query($conn, "UPDATE stock SET stock='$kurangin' WHERE idbarang='$idb'");
        $updatenya = mysqli_query($conn, "UPDATE keluar SET qty='$qty', penerima='$penerima' WHERE idkeluar='$idk'");
        if($kuranginstocknya && $updatenya){
            header('Location: keluar.php');
        } else {
            echo 'Gagal: ' . mysqli_error($conn);
            header('Location: keluar.php');
        }
    } else {
        // Jika qty baru lebih kecil dari qty lama
        $selisih = $qtyskrg - $qty;
        $tambahin = $stockskrg + $selisih;
        $tambahinstocknya = mysqli_query($conn, "UPDATE stock SET stock='$tambahin' WHERE idbarang='$idb'");
        $updatenya = mysqli_query($conn, "UPDATE keluar SET qty='$qty', penerima='$penerima' WHERE idkeluar='$idk'");
        if($tambahinstocknya && $updatenya){
            header('Location: keluar.php');
        } else {
            echo 'Gagal: ' . mysqli_error($conn);
            header('Location: keluar.php');
        }
    }
}

if (isset($_POST['hapusbarangkeluar'])) {
    $idb = $_POST['idb']; // ID barang
    $qty = $_POST['kty']; // Jumlah yang keluar
    $idk = $_POST['idk']; // ID keluar

    // Ambil data stok saat ini
    $getdatastock = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang='$idb'");
    $data = mysqli_fetch_array($getdatastock);
    $stock = $data['stock'];

    // Hitung stok setelah barang keluar dihapus
    $selisih = $stock + $qty;

    // Cek apakah stok akan menjadi kosong
    if ($selisih == 0) {
        // Jika stok kosong, hapus data barang dari tabel stock
        $hapusStock = mysqli_query($conn, "DELETE FROM stock WHERE idbarang='$idb'");
    } else {
        // Jika stok masih ada, update jumlah stok
        $updateStock = mysqli_query($conn, "UPDATE stock SET stock='$selisih' WHERE idbarang='$idb'");
    }

    // Hapus data barang keluar
    $hapusData = mysqli_query($conn, "DELETE FROM keluar WHERE idkeluar='$idk'");

    // Redirect berdasarkan hasil operasi
    if (($selisih == 0 && $hapusStock) || ($selisih > 0 && $updateStock) && $hapusData) {
        header('Location: keluar.php?status=success');
    } else {
        header('Location: keluar.php?status=error');
    }
}

if (isset($_POST['addadmin'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $queryinsert = mysqli_query($conn, "INSERT INTO login (email, password) VALUES ('$email', '$password')");
    if ($queryinsert) {
        header('Location: admin.php'); 
    } else {
        echo "Error: " . mysqli_error($conn);
        header('Location: admin.php');
    }
}


if (isset($_POST['updateadmin'])) {
    $emailbaru = $_POST['emailadmin'];
    $passwordbaru = $_POST['passwordbaru'];
    $idnya = $_POST['id'];

   
    $queryupdate = mysqli_query($conn, "UPDATE login SET email = '$emailbaru', password = '$passwordbaru' WHERE iduser = '$idnya'");

    if ($queryupdate) {
        header('Location: admin.php');
        exit(); 
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}


// hapus admin
if(isset($_POST['hapusadmin'])){
    $id = $_POST['id'];

    $queryupdate = mysqli_query($conn, "DELETE FROM LOGIN WHERE iduser='$id'");

    if ($querydelete) {
        header('Location: admin.php'); 
    } else {
        echo "Error: " . mysqli_error($conn);
        header('Location: admin.php');
    }
}
?>