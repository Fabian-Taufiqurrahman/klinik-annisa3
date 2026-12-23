<?php
require 'config.php';
if (isset($_SESSION['id_user'])) {
header("Location: index.php");
exit;
}
$klinik = getIdentitasKlinik($conn);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT
1");
$stmt->bind_param("s", $username);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
if ($user && password_verify($password, $user['password'])) {
session_regenerate_id(true);
$_SESSION['id_user'] = $user['id_user'];
$_SESSION['username'] = $user['username'];
$_SESSION['nama_lengkap'] = $user['nama_lengkap'];
$_SESSION['role'] = $user['role'];
header("Location: index.php");
exit;
} else {
$error = "Username atau kata sandi salah.";
}
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - <?= htmlspecialchars($klinik['nama_klinik']) ?></title>
<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.cs
s" rel="stylesheet">
<link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">

<div class="container">
<div class="row justify-content-center">
<div class="col-md-5 col-lg-4">
<div class="card border-0 shadow-sm">
<div class="card-body p-4">
<div class="text-center mb-4">
<h4 class="fw-bold text-primary mb-1"><?=

htmlspecialchars($klinik['nama_klinik']) ?></h4>

<small class="text-muted">Sistem Informasi

Pembayaran & Kwitansi</small>
</div>
<?php if ($error): ?>
<div class="alert alert-danger py-2"><?=

htmlspecialchars($error) ?></div>
<?php endif; ?>
<form method="POST">
<div class="mb-3">
<label class="form-label">Username</label>

<input type="text" name="username" class="form-
control" required autofocus placeholder="Masukkan username">

</div>
<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" name="password"
class="form-control" required placeholder="Masukkan password">

</div>
<button type="submit" class="btn btn-primary w-100

fw-semibold">Masuk</button>
</form>
<div class="mt-3 pt-3 border-top text-center">
<small class="text-muted">
Default login: <code>admin</code> /

<code>admin123</code>

</small>
</div>
</div>
</div>
</div>
</div>
</div>
</body>
</html>