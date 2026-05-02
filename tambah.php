<?php 
require_once 'partials/database.php';
$db = new Database();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $db->insert($_POST['nama'], $_POST['stok'], $_POST['kategori']);
    header("Location: index.php");
}
require_once 'layout/web_header.php';
?>
<div class="container py-5">
    <div class="card mx-auto shadow-lg p-4" style="max-width: 500px;">
        <h4 class="fw-bold mb-4 text-center">Tambah Produk Baru</h4>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama" class="form-control rounded-3" placeholder="Contoh: Meja Kerja Kayu" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Stok Unit</label>
                <input type="number" name="stok" class="form-control rounded-3" placeholder="0" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select rounded-3">
                    <option>Meja Kantor</option>
                    <option>Kursi Ergonomis</option>
                    <option>Lemari Arsip</option>
                    <option>Aksesoris Meja</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill fw-bold">Simpan ke Katalog</button>
            <a href="index.php" class="btn btn-link w-100 text-secondary mt-2">Batal</a>
        </form>
    </div>
</div>
<?php require_once 'layout/web_footer.php' ?>