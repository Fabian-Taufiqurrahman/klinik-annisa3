<?php
$page = basename($_SERVER['PHP_SELF']);
$klinik = getIdentitasKlinik($conn);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($klinik['nama_klinik']) ?> - Sistem
Pembayaran</title>
<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.cs
s" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-
icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
body {
overflow-x: hidden;
}
.sidebar {
width: 260px;
min-height: 100vh;
flex-shrink: 0;
}
.sidebar .nav-link {
color: rgba(255, 255, 255, 0.85);
border-radius: 0.375rem;
padding: 0.6rem 0.9rem;
margin-bottom: 0.25rem;
}

.sidebar .nav-link:hover {
background-color: rgba(255, 255, 255, 0.12);
color: #fff;
}
.sidebar .nav-link.active {
background-color: #fff;
color: #0d6efd;
font-weight: 600;
}
.main-content {
flex-grow: 1;
min-width: 0;
}
</style>
</head>
<body class="bg-light">
<!-- Topbar khusus layar kecil (Mobile) -->
<nav class="navbar navbar-dark bg-primary d-lg-none shadow-sm">
<div class="container-fluid">
<a class="navbar-brand fw-bold" href="index.php"><?=
htmlspecialchars($klinik['nama_klinik']) ?></a>

<button class="btn btn-outline-light btn-sm" type="button" data-bs-
toggle="offcanvas" data-bs-target="#sidebarMenu">

<i class="bi bi-list fs-5"></i>
</button>
</div>
</nav>
<div class="d-flex">
<!-- Sidebar (Desktop tetap tampil, Mobile jadi Offcanvas) -->
<div class="offcanvas-lg offcanvas-start bg-primary text-white sidebar
d-flex flex-column p-3 shadow" tabindex="-1" id="sidebarMenu">
<div class="d-flex justify-content-between align-items-center mb-3
pb-3 border-bottom border-white border-opacity-25">

<a href="index.php" class="text-white text-decoration-none fw-
bold fs-5">

<i class="bi bi-hospital me-2"></i><?=

htmlspecialchars($klinik['nama_klinik']) ?>

</a>

<button type="button" class="btn-close btn-close-white d-lg-
none" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu"></button>

</div>
<ul class="nav nav-pills flex-column mb-auto">

<li class="nav-item mt-3 mb-1 px-2 text-uppercase small text-
white-50 fw-semibold">Data Master</li>

<li class="nav-item">

<a href="pasien.php" class="nav-link <?= $page ==

'pasien.php' ? 'active' : '' ?>">

<i class="bi bi-people me-2"></i>Data Pasien
</a>
</li>
<li class="nav-item">
                <a href="dokter.php" class="nav-link <?= $page == 'dokter.php' ? 'active' : '' ?>">
                    <i class="bi bi-person-badge me-2"></i>Data Dokter
                </a>
            </li>
            <li class="nav-item">
                <a href="obat.php" class="nav-link <?= $page == 'obat.php' ? 'active' : '' ?>">
                    <i class="bi bi-capsule me-2"></i>Data Obat
                </a>
            </li>
            <li class="nav-item">
                <a href="identitas_klinik.php" class="nav-link <?= $page == 'identitas_klinik.php' ? 'active' : '' ?>">
                    <i class="bi bi-building me-2"></i>Identitas Klinik
                </a>
            </li>
<!-- Info User & Logout di bagian bawah Sidebar -->
<div class="pt-3 mt-3 border-top border-white border-opacity-25">
<div class="d-flex align-items-center justify-content-between

mb-2">

<div class="small lh-sm">
<div class="fw-semibold"><?=

htmlspecialchars($_SESSION['nama_lengkap'] ?? $_SESSION['username'])
?></div>

<span class="badge bg-light text-primary text-uppercase

mt-1"><?= htmlspecialchars($_SESSION['role'] ?? '') ?></span>

</div>
</div>
<a href="logout.php" class="btn btn-outline-light btn-sm w-100

mt-1" onclick="return confirm('Keluar dari sistem?')">

<i class="bi bi-box-arrow-right me-1"></i>Logout
</a>
</div>
</div>
<!-- Area Konten Utama -->
<main class="main-content p-4">
<div class="container-fluid">