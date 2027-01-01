<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama_kegiatan = $_POST['nama_kegiatan'];
    $tanggal       = $_POST['tanggal'];
    $waktu         = $_POST['waktu'];
    $tempat        = $_POST['tempat'];
    $deskripsi     = $_POST['deskripsi'];

    mysqli_query($conn, "INSERT INTO kegiatan (nama_kegiatan, tanggal, waktu, tempat, deskripsi)
                         VALUES ('$nama_kegiatan', '$tanggal', '$waktu', '$tempat', '$deskripsi')");

    header("location:index.php?page=kegiatan&status=sukses");
    exit;
}
?>

<h1 class="h3 fw-bold mb-4">Tambah Kegiatan</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="post" action="index.php?page=kegiatan_tambah">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Kegiatan</label>
                    <input type="text" name="nama_kegiatan" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tempat</label>
                    <input type="text" name="tempat" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Waktu</label>
                    <input type="time" name="waktu" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
                <a href="index.php?page=kegiatan" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>