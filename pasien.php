<?php
require 'config.php';
require 'auth.php';
$error = '';
// Simpan / Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$nama_pasien = trim($_POST['nama_pasien']);
$alamat = trim($_POST['alamat']);
$telp = trim($_POST['telp']);
$mode = $_POST['mode'];
try {
if ($mode === 'edit') {
$no_pasien = trim($_POST['no_pasien']);
$stmt = $conn->prepare("UPDATE pasien SET nama_pasien=?,

alamat=?, telp=? WHERE no_pasien=?");

$stmt->bind_param("ssss", $nama_pasien, $alamat, $telp,

$no_pasien);
} else {
$no_pasien = generateKodeMaster($conn, 'pasien', 'no_pasien',

'Ps-');

$stmt = $conn->prepare("INSERT INTO pasien (no_pasien,

nama_pasien, alamat, telp) VALUES (?, ?, ?, ?)");

$stmt->bind_param("ssss", $no_pasien, $nama_pasien, $alamat,

$telp);
}
$stmt->execute();
header("Location: pasien.php");
exit;
} catch (mysqli_sql_exception $e) {
$error = "Gagal menyimpan data: " . $e->getMessage();
}
}
// Hapus
if (isset($_GET['hapus'])) {
try {
$stmt = $conn->prepare("DELETE FROM pasien WHERE no_pasien = ?");
$stmt->bind_param("s", $_GET['hapus']);
$stmt->execute();
header("Location: pasien.php");
exit;
} catch (mysqli_sql_exception $e) {
$error = "Pasien tidak dapat dihapus karena sudah memiliki riwayat
kwitansi.";
}

}
// Ambil data untuk mode Edit
$editData = null;
if (isset($_GET['edit'])) {
$stmt = $conn->prepare("SELECT * FROM pasien WHERE no_pasien = ?");
$stmt->bind_param("s", $_GET['edit']);
$stmt->execute();
$editData = $stmt->get_result()->fetch_assoc();
}
// Pencarian Nama Pasien
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
if ($cari !== '') {
$stmtList = $conn->prepare("SELECT * FROM pasien WHERE nama_pasien LIKE
? ORDER BY no_pasien ASC");
$like = "%$cari%";
$stmtList->bind_param("s", $like);
$stmtList->execute();
$pasienList = $stmtList->get_result();
} else {
$pasienList = $conn->query("SELECT * FROM pasien ORDER BY no_pasien
ASC");
}
$nextNoPasien = generateKodeMaster($conn, 'pasien', 'no_pasien', 'Ps-');
require 'header.php';
?>
<?php if ($error): ?>
<div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<!-- Form di Atas -->
<div class="card border-0 shadow-sm mb-4">
<div class="card-header bg-white fw-bold">
<?= $editData ? 'Edit Data Pasien' : 'Tambah Data Pasien' ?>
</div>
<div class="card-body">
<form method="POST">
<input type="hidden" name="mode" value="<?= $editData ? 'edit' :

'tambah' ?>">

<div class="row g-3">
<div class="col-md-4">
<label class="form-label">No Pasien (Otomatis)</label>
<input type="text" name="no_pasien" class="form-control

bg-light fw-bold" readonly

value="<?=

htmlspecialchars($editData['no_pasien'] ?? $nextNoPasien) ?>">

</div>
<div class="col-md-4">
<label class="form-label">Nama Pasien</label>

<input type="text" name="nama_pasien" class="form-
control" required

value="<?=

htmlspecialchars($editData['nama_pasien'] ?? '') ?>">

</div>

<div class="col-md-4">
<label class="form-label">jenis kelamin</label>

<input type="text" name="JK" class="form-
control" required

value="<?=

htmlspecialchars($editData['JK'] ?? '') ?>">

</div>

<div class="col-md-4">
<label class="form-label">pekerjaan</label>

<input type="text" name="Pekerjaan" class="form-
control" required

value="<?=

htmlspecialchars($editData['Pekerjaan'] ?? '') ?>">

</div>

<div class="col-md-4">
<label class="form-label">No. Telepon</label>
<input type="text" name="telp" class="form-control"

required

value="<?= htmlspecialchars($editData['telp'] ??

'') ?>">

</div>
<div class="col-12">
<label class="form-label">Alamat</label>
<textarea name="alamat" class="form-control" rows="2"
required><?= htmlspecialchars($editData['alamat'] ?? '') ?></textarea>

</div>
</div>
<div class="mt-3 d-flex gap-2">

<button type="submit" class="btn btn-
primary">Simpan</button>

<?php if ($editData): ?>
<a href="pasien.php" class="btn btn-secondary">Batal</a>
<?php endif; ?>
</div>
</form>
</div>
</div>
<!-- Tabel di Bawah -->
<div class="card border-0 shadow-sm">

<div class="card-header bg-white d-flex flex-wrap justify-content-
between align-items-center gap-2 py-3">

<span class="fw-bold">Daftar Pasien</span>
<form method="GET" class="d-flex gap-2">

<input type="text" name="cari" class="form-control form-control-
sm" placeholder="Cari nama pasien..."

value="<?= htmlspecialchars($cari) ?>">

<button type="submit" class="btn btn-sm btn-outline-
primary">Cari</button>

<?php if ($cari !== ''): ?>

<a href="pasien.php" class="btn btn-sm btn-outline-
secondary">Reset</a>

<?php endif; ?>
</form>
</div>
<div class="card-body table-responsive">
<table class="table table-striped table-hover align-middle">
<thead class="table-light">
<tr>
<th>No Pasien</th>
<th>Nama Pasien</th>
<th>JK</th>
<th>Pekerjaan</th>
<th>Alamat</th>
<th>Telp</th>
<th class="text-center" style="width: 150px;">Aksi</th>
</tr>
</thead>
<tbody>
<?php if ($pasienList->num_rows > 0): ?>
<?php while ($row = $pasienList->fetch_assoc()): ?>
<tr>
<td class="fw-bold"><?=htmlspecialchars($row['no_pasien']) ?></td>
<td><?= htmlspecialchars($row['nama_pasien'])?></td>
<td><?= htmlspecialchars($row['JK'])?></td>
<td><?= htmlspecialchars($row['Pekerjaan'])?></td>
<td><?= htmlspecialchars($row['alamat']) ?></td>
<td><?= htmlspecialchars($row['telp']) ?></td>
<td class="text-center">
<a href="pasien.php?edit=<?=

urlencode($row['no_pasien']) ?>" class="btn btn-sm btn-warning">Edit</a>

<a href="pasien.php?hapus=<?=
urlencode($row['no_pasien']) ?>" class="btn btn-sm btn-danger"
onclick="return confirm('Hapus pasien ini?')">Hapus</a>

</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
<td colspan="5" class="text-center text-muted py-3">
<?= $cari !== '' ? 'Pasien dengan nama "' .
htmlspecialchars($cari) . '" tidak ditemukan.' : 'Belum ada data pasien.' ?>

</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>
<?php require 'footer.php';
?>