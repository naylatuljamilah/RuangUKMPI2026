<?php
include "koneksi.php";
$pesan_error = "";

if (isset($_POST['simpan'])) {
    $nama     = $_POST['nama'];
    $nim      = $_POST['nim'];
    $prodi    = $_POST['prodi'];
    $angkatan = $_POST['angkatan'];
    $jabatan  = $_POST['jabatan'];
    $no_hp    = $_POST['no_hp'];
    $status   = $_POST['status'];

    $cek = mysqli_query($conn, "SELECT * FROM anggota WHERE nim='$nim'");

    if (mysqli_num_rows($cek) > 0) {
        $pesan_error = "NIM sudah terdaftar!";
    } else {
        mysqli_query($conn, "INSERT INTO anggota (nama, nim, prodi, angkatan, jabatan, no_hp, status)
                             VALUES ('$nama', '$nim', '$prodi', '$angkatan', '$jabatan', '$no_hp', '$status')");

        header("location:index.php?page=anggota&status=sukses");
        exit;
    }
}
?>

<h1 class="h3 fw-bold mb-4">Tambah Anggota</h1>

<?php if ($pesan_error != "") { ?>
    <div class="alert alert-danger"><?php echo $pesan_error; ?></div>
<?php } ?>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="post" action="index.php?page=anggota_tambah">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Program Studi</label>
                    <input type="text" name="prodi" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Angkatan</label>
                    <input type="text" name="angkatan" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jabatan</label>
                    <input type="text" name="jabatan" class="form-control" value="Anggota" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="no_hp" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
                <a href="index.php?page=anggota" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>