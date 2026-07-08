<?php

include "includes/koneksi.php";

$id = (int)$_POST['id'];

$nama = htmlspecialchars($_POST['nama_minuman']);
$kategori = htmlspecialchars($_POST['kategori']);
$brand = htmlspecialchars($_POST['brand']);
$harga = (int)$_POST['harga'];
$rating = (int)$_POST['rating'];
$tanggal = $_POST['tanggal_dicoba'];
$catatan = htmlspecialchars($_POST['catatan']);

$sql = "UPDATE minuman SET

nama_minuman='$nama',
kategori='$kategori',
brand='$brand',
harga='$harga',
rating='$rating',
tanggal_dicoba='$tanggal',
catatan='$catatan'

WHERE id='$id'";

$query = mysqli_query($conn,$sql);

if($query){

    echo "<script>

    alert('Journal berhasil diperbarui!');

    window.location='index.php';

    </script>";

}else{

    echo "<script>

    alert('Update gagal!');

    window.history.back();

    </script>";

}