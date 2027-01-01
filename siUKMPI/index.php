<?php
include "koneksi.php";

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$halaman_allowed = array('home', 'anggota', 'kegiatan', 'absensi', 'anggota_tambah', 'kegiatan_tambah');
$is_valid_page = in_array($page, $halaman_allowed, true) && file_exists("pages/$page.php");

$titles = array(
    'home'     => 'Beranda',
    'anggota'  => 'Anggota',
    'kegiatan' => 'Kegiatan',
    'absensi'  => 'Absensi',
    'anggota_tambah'  => 'Tambah Anggota',
    'kegiatan_tambah' => 'Tambah Kegiatan'
);
if (!$is_valid_page) {
    http_response_code(404);
    $content_file = 'pages/404.php';
    $page_title = 'Halaman Tidak Ditemukan';
} 
else {
    $content_file = "pages/$page.php";
    $page_title = $titles[$page];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?> | Sistem Informasi UKM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100 bg-body-tertiary">

<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Sistem Informasi UKM</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarDrawer" aria-controls="navbarDrawer" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarDrawer">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($is_valid_page && $page === 'home') ? 'active' : ''; ?>" <?php echo ($is_valid_page && $page === 'home') ? 'aria-current="page"' : ''; ?> href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($is_valid_page && $page === 'anggota') ? 'active' : ''; ?>" <?php echo ($is_valid_page && $page === 'anggota') ? 'aria-current="page"' : ''; ?> href="index.php?page=anggota">Anggota</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($is_valid_page && $page === 'kegiatan') ? 'active' : ''; ?>" <?php echo ($is_valid_page && $page === 'kegiatan') ? 'aria-current="page"' : ''; ?> href="index.php?page=kegiatan">Kegiatan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($is_valid_page && $page === 'absensi') ? 'active' : ''; ?>" <?php echo ($is_valid_page && $page === 'absensi') ? 'aria-current="page"' : ''; ?> href="index.php?page=absensi">Absensi</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main class="container my-4 flex-grow-1">
    <?php include $content_file; ?>
</main>

<footer class="bg-white border-top py-4 mt-auto">
    <div class="container">
        <div class="row g-4 pb-3 border-bottom">
            <div class="col-12 col-md-5">
                <h2 class="h6 fw-bold mb-2">Sistem Informasi UKM</h2>
                <p class="small text-secondary mb-0">
                    Aplikasi web sederhana untuk mengelola data anggota, kegiatan, dan absensi UKM.
                </p>
            </div>

            <div class="col-6 col-md-4">
                <h2 class="h6 fw-bold mb-2">Informasi</h2>
                <ul class="list-unstyled d-flex flex-column gap-1 mb-0 small text-secondary">
                    <li>Pemrograman Web</li>
                    <li>Teknik Informatika</li>
                    <li>Universitas Islam Madura</li>
                </ul>
            </div>
        </div>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 pt-3 small text-secondary">
            <span>&copy; <?php echo date('Y'); ?> Sistem Informasi UKM 2026.</span>
            <span>Dibangun dengan PHP &amp; Bootstrap</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>