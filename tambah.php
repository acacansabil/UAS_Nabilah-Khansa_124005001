<?php
include "includes/koneksi.php";
include "includes/header.php";
?>

<div class="form-container">

    <div class="form-card">

        <h2>
            <i class="fa-solid fa-circle-plus"></i>
            Add New Journal
        </h2>

        <form action="simpan.php" method="POST">

            <div class="input-group">
                <label>Nama Minuman</label>
                <input type="text"
                    name="nama_minuman"
                    placeholder="Contoh: Matcha Latte"
                    required>
            </div>

            <div class="input-group">
                <label>Kategori</label>

                <select name="kategori" required>

                    <option value="">-- Pilih Kategori --</option>
                    <option value="Coffee">☕ Coffee</option>
                    <option value="Matcha">🍵 Matcha</option>

                </select>

            </div>

            <div class="input-group">
                <label>Brand</label>

                <input type="text"
                    name="brand"
                    placeholder="Contoh: Fore Coffee"
                    required>

            </div>

            <div class="input-group">
                <label>Harga</label>

                <input type="number"
                    name="harga"
                    min="1000"
                    placeholder="30000"
                    required>

            </div>

            <div class="input-group">

                <label>Rating</label>

                <select name="rating" required>

                    <option value="">Pilih Rating</option>

                    <option value="1">⭐</option>
                    <option value="2">⭐⭐</option>
                    <option value="3">⭐⭐⭐</option>
                    <option value="4">⭐⭐⭐⭐</option>
                    <option value="5">⭐⭐⭐⭐⭐</option>

                </select>

            </div>

            <div class="input-group">

                <label>Tanggal Dicoba</label>

                <input type="date"
                    name="tanggal_dicoba"
                    required>

            </div>

            <div class="input-group">

                <label>Catatan</label>

                <textarea
                    name="catatan"
                    rows="5"
                    placeholder="Contoh: Matchanya creamy dan tidak terlalu manis"></textarea>

            </div>

            <div class="button-group">

                <button class="btn" type="submit">

                    <i class="fa-solid fa-floppy-disk"></i>

                    Save Journal

                </button>

                <a href="index.php" class="btn-secondary">

                    <i class="fa-solid fa-arrow-left"></i>

                    Back

                </a>

            </div>

        </form>

    </div>

</div>

<?php
include "includes/footer.php";
?>