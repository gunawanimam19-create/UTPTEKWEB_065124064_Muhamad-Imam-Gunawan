<?php 
require_once 'partials/database.php';
$db = new Database();

if(!isset($_GET['id'])) { header("Location: index.php"); }
$data = $db->getById($_GET['id']);

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $db->update($_GET['id'], $_POST['nama'], $_POST['stok'], $_POST['kategori']);
    header("Location: index.php");
}
require_once 'layout/web_header.php';
?>
<div class="container py-5">
    <div class="card mx-auto shadow-lg p-4" style="max-width: 500px;">
        <h4 class="fw-bold mb-4 text-center text-warning">Edit Informasi Produk</h4>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama" class="form-control" value="<?= $data['nama_produk'] ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Stok Unit</label>
                <input type="number" name="stok" class="form-control" value="<?= $data['stok'] ?>" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select">
                    <?php 
                    $kats = ['Meja Kantor', 'Kursi Ergonomis', 'Lemari Arsip', 'Aksesoris Meja'];
                    foreach($kats as $k) {
                        $sel = ($data['kategori'] == $k) ? 'selected' : '';
                        echo "<option value='$k' $sel>$k</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-warning w-100 py-2 rounded-pill fw-bold">Perbarui Data</button>
            <a href="index.php" class="btn btn-link w-100 text-secondary mt-2">Batal</a>
        </form>
    </div>
</div>
<?php require_once 'layout/web_footer.php' ?>