<?php
require 'config.php';
require 'auth.php';
// Hapus Kwitansi
if (isset($_GET['hapus'])) {
$no = $_GET['hapus'];
$stmt = $conn->prepare("DELETE FROM kwitansi WHERE no_kwitansi = ?");
$stmt->bind_param("s", $no);
$stmt->execute();
header("Location: index.php?msg=deleted");
exit;
}
// Ringkasan Statistik
$jmlPasien = $conn->query("SELECT COUNT(*) AS total FROM pasien")->fetch_assoc()['total'];
$jmlDokter = $conn->query("SELECT COUNT(*) AS total FROM dokter")->fetch_assoc()['total'];
$jmlObat = $conn->query("SELECT COUNT(*) AS total FROM obat")->fetch_assoc()['total'];
$jmlKwitansi = $conn->query("SELECT COUNT(*) AS total FROM kwitansi")->fetch_assoc()['total'];

require 'header.php';
?>

<div class="row g-3 mb-4">
<div class="col-md-3">
<div class="card border-0 shadow-sm text-bg-primary">
<div class="card-body">
<h6 class="card-title mb-1">Total Pasien</h6>
<h3 class="fw-bold mb-0"><?= $jmlPasien ?></h3>
</div>
</div>
</div>
<div class="col-md-3">
<div class="card border-0 shadow-sm text-bg-success">
<div class="card-body">
<h6 class="card-title mb-1">Total Dokter</h6>
<h3 class="fw-bold mb-0"><?= $jmlDokter ?></h3>
</div>
</div>
</div>
<div class="col-md-3">
<div class="card border-0 shadow-sm text-bg-warning">
<div class="card-body">
<h6 class="card-title mb-1">Jenis Obat</h6>
<h3 class="fw-bold mb-0"><?= $jmlObat ?></h3>
</div>
</div>
</div>
<div class="col-md-3">
<div class="card border-0 shadow-sm text-bg-info text-white">
<div class="card-body">
<h6 class="card-title mb-1">Total Kwitansi</h6>
<h3 class="fw-bold mb-0"><?= $jmlKwitansi ?></h3>
</div>
</div>
</div>
</div>
<?php require 'footer.php';
?>