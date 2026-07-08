<?php
include "includes/koneksi.php";
include "includes/header.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM minuman WHERE id = $id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>
        alert('Data tidak ditemukan!');
        window.location='index.php';
    </script>";
    exit;
}
?>

<div class="form-container">

    <div class="form-card">

        <h2>
            <i class="fa-solid fa-pen-to-square"></i>
            Update Journal
        </h2>

        <form action="update.php" method="POST">

            <input type="hidden" name="id" value="<?= $data['id']; ?>">

            <div class="input-group">
                <label>Nama Minuman</label>
                <input type="text"
                       name="nama_minuman"
                       value="<?= htmlspecialchars($data['nama_minuman']); ?>"
                       required>
            </div>

            <div class="input-group">
                <label>Kategori</label>

                <select name="kategori" required>

                    <option value="Coffee"
                        <?= $data['kategori']=="Coffee" ? "selected" : ""; ?>>
                        ☕ Coffee
                    </option>

                    <option value="Matcha"
                        <?= $data['kategori']=="Matcha" ? "selected" : ""; ?>>
                        🍵 Matcha
                    </option>

                </select>
            </div>

            <div class="input-group">
                <label>Brand</label>
                <input type="text"
                       name="brand"
                       value="<?= htmlspecialchars($data['brand']); ?>"
                       required>
            </div>

            <div class="input-group">
                <label>Harga</label>
                <input type="number"
                       name="harga"
                       value="<?= $data['harga']; ?>"
                       required>
            </div>

            <div class="input-group">
                <label>Rating</label>

                <select name="rating">

                    <?php
                    for($i=1;$i<=5;$i++){
                    ?>

                    <option value="<?= $i ?>"
                        <?= $data['rating']==$i ? "selected" : ""; ?>>

                        <?= str_repeat("⭐",$i); ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <div class="input-group">
                <label>Tanggal Dicoba</label>

                <input type="date"
                       name="tanggal_dicoba"
                       value="<?= $data['tanggal_dicoba']; ?>"
                       required>

            </div>

            <div class="input-group">
                <label>Catatan</label>

                <textarea
                    name="catatan"
                    rows="5"><?= htmlspecialchars($data['catatan']); ?></textarea>

            </div>

            <div class="button-group">

                <button class="btn" type="submit">

                    <i class="fa-solid fa-floppy-disk"></i>

                    Update Journal

                </button>

                <a href="index.php" class="btn-secondary">

                    Back

                </a>

            </div>

        </form>

    </div>

</div>

<?php
include "includes/footer.php";
?>