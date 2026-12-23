<?php
if (session_status() === PHP_SESSION_NONE) {
session_start();
}
$host = "localhost";
$user = "root";
$pass = "";
$db = "klinik_annisa";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
die("Koneksi database gagal: " . $e->getMessage());
}
// Seed akun default (admin / admin123 & kasir / kasir123) jika tabel users masih kosong
$cekUser = $conn->query("SELECT COUNT(*) AS jml FROM users")->fetch_assoc()['jml'];
if ((int)$cekUser === 0) {
$stmtSeed = $conn->prepare("INSERT INTO users (username, password,
nama_lengkap, role) VALUES (?, ?, ?, ?)");
$defaultUsers = [
['admin', password_hash('admin123', PASSWORD_DEFAULT),
'Administrator Klinik', 'admin'],
['kasir', password_hash('kasir123', PASSWORD_DEFAULT), 'Staf Kasir',
'kasir'],
];
foreach ($defaultUsers as $u) {
$stmtSeed->bind_param("ssss", $u[0], $u[1], $u[2], $u[3]);
$stmtSeed->execute();
}
}
// Ambil Identitas Klinik secara dinamis
function getIdentitasKlinik($conn) {
$res = $conn->query("SELECT * FROM identitas_klinik ORDER BY id_klinik
ASC LIMIT 1");
$data = $res->fetch_assoc();
if (!$data) {
return [
'id_klinik' => 0,
'nama_klinik' => 'Klinik Annisa',
'alamat' => 'Jl Percetakan Negara NO 2',

'kota' => 'Jakarta',
'telp' => '-'
];
}
return $data;
}
// Auto-Numbering Master: Ps-001, Dr-001, Obt-001
function generateKodeMaster($conn, $table, $column, $prefix) {
$prefixLen = strlen($prefix) + 1; // posisi setelah prefix + '-'
$sql = "SELECT MAX(CAST(SUBSTRING($column, $prefixLen) AS UNSIGNED)) AS
max_no

FROM $table
WHERE $column LIKE ?";
$stmt = $conn->prepare($sql);
$like = $prefix . "%";
$stmt->bind_param("s", $like);
$stmt->execute();
$maxNo = (int)($stmt->get_result()->fetch_assoc()['max_no'] ?? 0);
return $prefix . str_pad($maxNo + 1, 3, '0', STR_PAD_LEFT);
}
// Auto-Numbering Transaksi: Inv/001/Bulan/Tahun
function generateNoKwitansi($conn, $tanggal = null) {
$ts = $tanggal ? strtotime($tanggal) : time();
$bulan = date('m', $ts);
$tahun = date('Y', $ts);
$sql = "SELECT MAX(CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(no_kwitansi,
'/', 2), '/', -1) AS UNSIGNED)) AS max_no

FROM kwitansi
WHERE no_kwitansi LIKE 'Inv/%'";
$res = $conn->query($sql);
$maxNo = (int)($res->fetch_assoc()['max_no'] ?? 0);
$urut = str_pad($maxNo + 1, 3, '0', STR_PAD_LEFT);
return "Inv/$urut/$bulan/$tahun";
}
function rupiah($angka) {
return "Rp. " . number_format((float)$angka, 0, ',', '.');
}
function formatAngka($angka) {
return number_format((float)$angka, 0, ',', '.');
}
?>