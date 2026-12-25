<?php
include "koneksi.php";

$q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM anggota");
$row = mysqli_fetch_assoc($q);
$jumlah_anggota = $row['total'];

$q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM kegiatan");
$row = mysqli_fetch_assoc($q);
$jumlah_kegiatan = $row['total'];

$q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM absensi");
$row = mysqli_fetch_assoc($q);
$jumlah_absensi = $row['total'];
?>
<section class="hero-section p-4 p-md-5 mb-4 bg-white border rounded-3 shadow-sm">
    <h1 class="h3 fw-bold">Sistem Informasi UKM</h1>
    <p class="text-secondary mb-3">
        Kelola data anggota, jadwal kegiatan, dan kehadiran UKM dalam satu tempat.
    </p>
    <div class="d-flex flex-wrap gap-2">
        <a href="index.php?page=anggota" class="btn btn-success">Kelola Anggota</a>
        <a href="index.php?page=absensi" class="btn btn-outline-success">Catat Absensi</a>
    </div>
</section>

<section aria-label="Menu utama">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h2 class="h5 card-title">Anggota</h2>
                    <p class="display-6 fw-bold text-success mb-1"><?php echo $jumlah_anggota; ?></p>
                    <p class="card-text text-secondary">Tambah dan lihat data anggota UKM.</p>
                    <a href="index.php?page=anggota" class="btn btn-sm btn-success">Buka</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h2 class="h5 card-title">Kegiatan</h2>
                    <p class="display-6 fw-bold text-success mb-1"><?php echo $jumlah_kegiatan; ?></p>
                    <p class="card-text text-secondary">Atur jadwal rapat, latihan, dan acara.</p>
                    <a href="index.php?page=kegiatan" class="btn btn-sm btn-success">Buka</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h2 class="h5 card-title">Absensi</h2>
                    <p class="display-6 fw-bold text-success mb-1"><?php echo $jumlah_absensi; ?></p>
                    <p class="card-text text-secondary">Catat siapa yang hadir di setiap kegiatan.</p>
                    <a href="index.php?page=absensi" class="btn btn-sm btn-success">Buka</a>
                </div>
            </div>
        </div>
    </div>
</section>