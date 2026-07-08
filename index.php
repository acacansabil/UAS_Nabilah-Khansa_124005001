<?php
include "includes/koneksi.php";

// Mengambil seluruh data
$query = mysqli_query($conn, "SELECT * FROM minuman ORDER BY id DESC");

// Statistik Dashboard
$totalJournal = mysqli_num_rows($query);

$dataJournal = mysqli_query(
    $conn,
    "SELECT * FROM minuman ORDER BY id DESC"
);

$coffee = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM minuman WHERE kategori='Coffee'")
);

$matcha = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM minuman WHERE kategori='Matcha'")
);

// Header
include "includes/header.php";
?>

<section class="hero">

    <div>

        <h1>Discover Your Favorite Brew</h1>

        <p>Coffee & Matcha Journal</p>

        <p>Start Documenting Every Cup You've Tasted</p>

        <a href="tambah.php" class="btn">

            <i class="fa-solid fa-plus"></i>

            Add Journal

        </a>

    </div>

<section class="gallery">

<div class="gallery-card">

<img src="property/images/coffee.jpg">

<h3>Coffee</h3>

</div>

<div class="gallery-card">

<img src="property/images/matcha.jpg">

<h3>Matcha</h3>

</div>

<div class="gallery-card">

<img src="property/images/beans.jpg">

<h3>Beans</h3>

</div>

</section>

</section>

<div class="container">

<div class="dashboard">

<div class="card">

    <img src="property/images/coffee-card.png" class="card-image">

    <h2><?= $coffee ?></h2>

    <p>Coffee</p>

</div>

<div class="card">

    <img src="property/images/matcha-card.png" class="card-image">

    <h2><?= $matcha ?></h2>

    <p>Matcha</p>

</div>

<div class="card">

<h2>5 ★</h2>

<p>Maximum Rating</p>

</div>

<div class="card">

<h2><?= $totalJournal ?></h2>

<p>Total Journal</p>

</div>

</div>

<section class="section">

<div class="section-title">

<h2>Journal Collection</h2>

<a href="tambah.php" class="btn">

<i class="fa-solid fa-plus"></i>

Tambah Data

</a>

</div>

<input
type="text"
id="searchInput"
class="search"
placeholder="Cari Minuman...">

<br><br>

<table id="journalTable">

<thead>

<tr>

<th>No</th>

<th>Nama</th>

<th>Kategori</th>

<th>Brand</th>

<th>Harga</th>

<th>Rating</th>

<th>Tanggal</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no = 1;

while($data = mysqli_fetch_assoc($dataJournal)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $data['nama_minuman']; ?></td>

<td>

<?php

if($data['kategori']=="Coffee"){
echo "<span class='badge-coffee'>Coffee</span>";
}else{
echo "<span class='badge-matcha'>Matcha</span>";
}

?>

</td>

<td><?= $data['brand']; ?></td>

<td>
Rp <?= number_format($data['harga'],0,',','.'); ?>
</td>

<td>

<?php

for($i=1;$i<=$data['rating'];$i++){
echo "⭐";
}

?>

</td>

<td><?= $data['tanggal_dicoba']; ?></td>

<td>

<a class="btn-edit"
href="edit.php?id=<?= $data['id']; ?>">

Edit

</a>

<a class="btn-delete"
href="hapus.php?id=<?= $data['id']; ?>"
onclick="return konfirmasiHapus()">

Delete

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</section>

</div>

<?php include "includes/footer.php"; ?>