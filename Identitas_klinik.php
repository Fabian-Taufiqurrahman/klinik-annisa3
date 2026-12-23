<?php
require 'config.php';
require 'auth.php';

$error = '';
$msg   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_klinik   = (int)$_POST['id_klinik'];
    $nama_klinik = trim($_POST['nama_klinik']);
    $alamat      = trim($_POST['alamat']);
    $kota        = trim($_POST['kota']);
    $telp        = trim($_POST['telp']);

    try {
        if ($id_klinik > 0) {
            $stmt = $conn->prepare("UPDATE identitas_klinik SET nama_klinik=?, alamat=?, kota=?, telp=? WHERE id_klinik=?");
            $stmt->bind_param("ssssi", $nama_klinik, $alamat, $kota, $telp, $id_klinik);
        } else {
            $stmt = $conn->prepare("INSERT INTO identitas_klinik (nama_klinik, alamat, kota, telp) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nama_klinik, $alamat, $kota, $telp);
        }
        $stmt->execute();
        $msg = "Identitas klinik berhasil disimpan.";
    } catch (mysqli_sql_exception $e) {
        $error = "Gagal menyimpan data: " . $e->getMessage();
    }
}

$klinikData = getIdentitasKlinik($conn);
require 'header.php';
?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($msg): ?>
    <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">
        Pengaturan Identitas Klinik
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="id_klinik" value="<?= (int)$klinikData['id_klinik'] ?>">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Klinik</label>
                    <input type="text" name="nama_klinik" class="form-control" required
                        value="<?= htmlspecialchars($klinikData['nama_klinik']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kota</label>
                    <input type="text" name="kota" class="form-control" required
                        value="<?= htmlspecialchars($klinikData['kota']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="telp" class="form-control" required
                        value="<?= htmlspecialchars($klinikData['telp']) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" required><?= htmlspecialchars($klinikData['alamat']) ?></textarea>
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php require 'footer.php'; 
?>