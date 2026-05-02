<?php 
require_once 'partials/database.php';
$db = new Database();

if(isset($_GET['del'])) {
    $db->delete($_GET['del']);
    header("Location: index.php");
}

$produk = $db->getAll();
require_once 'layout/web_header.php'; 
?>
<div class="container">
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h2 class="fw-bold text-dark">Katalog Furniture Kantor</h2>
            <p class="text-secondary">Kelola inventaris Maroon Company dengan mudah.</p>
        </div>
        <div class="col-auto">
            <a href="tambah.php" class="btn btn-primary rounded-pill px-4 shadow"><i class="bi bi-plus-lg me-2"></i>Tambah Produk</a>
        </div>
    </div>

    <div class="row g-4">
        <?php while($row = $produk->fetch_assoc()): ?>
        <div class="col-md-4 col-sm-6">
            <div class="card h-100 shadow-sm p-3">
                <div class="card-body text-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex p-3 mb-3">
                        <i class="bi bi-box-seam fs-3"></i>
                    </div>
                    <h5 class="card-title fw-bold"><?= $row['nama_produk'] ?></h5>
                    <p class="badge bg-secondary rounded-pill mb-3"><?= $row['kategori'] ?></p>
                    <p class="text-muted mb-4">Stok tersedia: <strong><?= $row['stok'] ?> Unit</strong></p>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-outline-warning btn-sm px-3">Edit</a>
                        <a href="index.php?del=<?= $row['id'] ?>" class="btn btn-outline-danger btn-sm px-3" onclick="return confirm('Hapus barang ini?')">Hapus</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
<?php require_once 'layout/web_footer.php' ?>