<?php

include "includes/koneksi.php";

$nama = htmlspecialchars($_POST['nama_minuman']);
$kategori = htmlspecialchars($_POST['kategori']);
$brand = htmlspecialchars($_POST['brand']);
$harga = (int)$_POST['harga'];
$rating = (int)$_POST['rating'];
$tanggal = $_POST['tanggal_dicoba'];
$catatan = htmlspecialchars($_POST['catatan']);

$sql = "INSERT INTO minuman
(
nama_minuman,
kategori,
brand,
harga,
rating,
tanggal_dicoba,
catatan
)

VALUES
(
'$nama',
'$kategori',
'$brand',
'$harga',
'$rating',
'$tanggal',
'$catatan'
)";

$query = mysqli_query($conn, $sql);

if($query){

    echo "<script>

    alert('Journal berhasil ditambahkan!');

    window.location='index.php';

    </script>";

}else{

    echo "<script>

    alert('Gagal menambahkan data!');

    window.history.back();

    </script>";

}