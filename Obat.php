<?php
require 'config.php';
require 'auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_obat = trim($_POST['nama_obat']);
    $satuan    = trim($_POST['satuan']);
    $harga     = (int)$_POST['harga'];
    $stok      = (int)$_POST['stok'];
    $mode      = $_POST['mode'];

    try {
        if ($mode === 'edit') {
            $kode_obat = trim($_POST['kode_obat']);
            $stmt = $conn->prepare("UPDATE obat SET nama_obat=?, satuan=?, harga=?, stok=? WHERE kode_obat=?");
            $stmt->bind_param("ssiis", $nama_obat, $satuan, $harga, $stok, $kode_obat);
        } else {
            $kode_obat = generateKodeMaster($conn, 'obat', 'kode_obat', 'Obt-');
            $stmt = $conn->prepare("INSERT INTO obat (kode_obat, nama_obat, satuan, harga, stok) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssii", $kode_obat, $nama_obat, $satuan, $harga, $stok);
        }
        $stmt->execute();
        header("Location: obat.php");
        exit;
    } catch (mysqli_sql_exception $e) {
        $error = "Gagal menyimpan data: " . $e->getMessage();
    }
}

if (isset($_GET['hapus'])) {
    try {
        $stmt = $conn->prepare("DELETE FROM obat WHERE kode_obat=?");
        $stmt->bind_param("s", $_GET['hapus']);
        $stmt->execute();
        header("Location: obat.php");
        exit;
    } catch (mysqli_sql_exception $e) {
        $error = "Obat tidak dapat dihapus karena sudah digunakan pada transaksi kwitansi.";
    }
}

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM obat WHERE kode_obat=?");
    $stmt->bind_param("s", $_GET['edit']);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}

$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
if ($cari !== '') {
    $stmtList = $conn->prepare("SELECT * FROM obat WHERE nama_obat LIKE ? ORDER BY kode_obat ASC");
    $like = "%$cari%";
    $stmtList->bind_param("s", $like);
    $stmtList->execute();
    $obatList = $stmtList->get_result();
} else {
    $obatList = $conn->query("SELECT * FROM obat ORDER BY kode_obat ASC");
}

$nextKode = generateKodeMaster($conn, 'obat', 'kode_obat', 'Obt-');
require 'header.php';
?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">
        <?= $editData ? 'Edit Data Obat' : 'Tambah Data Obat' ?>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="mode" value="<?= $editData ? 'edit' : 'tambah' ?>">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Obat (Otomatis)</label>
                    <input type="text" name="kode_obat" class="form-control bg-light fw-bold" readonly
                        value="<?= htmlspecialchars($editData ? $editData['kode_obat'] : $nextKode) ?>">
                </div>
                <div class="col-md-8">
                    <label class="form-label">Nama Obat</label>
                    <input type="text" name="nama_obat" class="form-control" required
                        value="<?= htmlspecialchars($editData ? $editData['nama_obat'] : '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Satuan</label>
                    <input type="text" name="satuan" class="form-control" placeholder="Tablet / Botol / Strip" required
                        value="<?= htmlspecialchars($editData && isset($editData['satuan']) ? $editData['satuan'] : '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" required
                        value="<?= htmlspecialchars($editData && isset($editData['harga']) ? $editData['harga'] : '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" required
                        value="<?= htmlspecialchars($editData && isset($editData['stok']) ? $editData['stok'] : '') ?>">
                </div>
            </div>
            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <?php if ($editData): ?>
                    <a href="obat.php" class="btn btn-secondary">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <span class="fw-bold">Daftar Obat</span>
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari nama obat..."
                value="<?= htmlspecialchars($cari) ?>">
            <button type="submit" class="btn btn-sm btn-outline-primary">Cari</button>
            <?php if ($cari !== ''): ?>
                <a href="obat.php" class="btn btn-sm btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </form>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode Obat</th>
                    <th>Nama Obat</th>
                    <th>Satuan</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th class="text-center" style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($obatList->num_rows > 0): ?>
                    <?php while ($row = $obatList->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-bold"><?= htmlspecialchars($row['kode_obat']) ?></td>
                            <td><?= htmlspecialchars($row['nama_obat']) ?></td>
                            <td><?= htmlspecialchars(isset($row['satuan']) ? $row['satuan'] : '-') ?></td>
                            <td><?= rupiah(isset($row['harga']) ? $row['harga'] : 0) ?></td>
                            <td><?= formatAngka(isset($row['stok']) ? $row['stok'] : 0) ?></td>
                            <td class="text-center">
                                <a href="obat.php?edit=<?= urlencode($row['kode_obat']) ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="obat.php?hapus=<?= urlencode($row['kode_obat']) ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Hapus obat ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">Belum ada data obat.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'footer.php'; 
?>