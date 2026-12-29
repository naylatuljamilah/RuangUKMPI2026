<?php
include "koneksi.php";
$pesan_error   = "";

if (isset($_POST['simpan'])) {
    $id_kegiatan = $_POST['id_kegiatan'];
    $id_anggota  = $_POST['id_anggota'];
    $status      = $_POST['status'];
    $keterangan  = $_POST['keterangan'];

    $cek = mysqli_query($conn, "SELECT * FROM absensi
                                   WHERE id_kegiatan='$id_kegiatan' AND id_anggota='$id_anggota'");

    if (mysqli_num_rows($cek) > 0) {
        $pesan_error = "Anggota ini sudah diabsen di kegiatan tersebut!";
    } else {
        mysqli_query($conn, "INSERT INTO absensi (id_kegiatan, id_anggota, status, keterangan)
                                VALUES ('$id_kegiatan', '$id_anggota', '$status', '$keterangan')");

        header("location:index.php?page=absensi&status=sukses");
        exit;
    }
} 
$data_kegiatan = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY tanggal DESC");
$data_anggota  = mysqli_query($conn, "SELECT * FROM anggota ORDER BY nama");

$query = mysqli_query($conn, "SELECT absensi.*, kegiatan.nama_kegiatan, kegiatan.tanggal, anggota.nama, anggota.nim
                                 FROM absensi
                                 JOIN kegiatan ON absensi.id_kegiatan = kegiatan.id
                                 JOIN anggota ON absensi.id_anggota = anggota.id_anggota
                                 ORDER BY kegiatan.tanggal DESC, anggota.nama");
$jumlah = mysqli_num_rows($query);
?>

<h1 class="h3 fw-bold mb-4">Absensi</h1>

<?php if (isset($_GET['status']) && $_GET['status'] == "sukses") { ?>
    <div class="alert alert-success">Data berhasil disimpan!</div>
<?php } ?>

<?php if (mysqli_num_rows($data_kegiatan) == 0 || mysqli_num_rows($data_anggota) == 0) { ?>
    <div class="alert alert-warning">Isi dulu data anggota dan data kegiatan sebelum mencatat absensi.</div>
<?php } ?>

<?php if ($pesan_error != "") { ?>
    <div class="alert alert-danger"><?php echo $pesan_error; ?></div>
<?php } ?>

<!-- Form catat absensi -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-success text-white">Catat Absensi</div>
    <div class="card-body">
        <form method="post" action="">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Kegiatan</label>
                    <select name="id_kegiatan" class="form-select" required>
                        <option value="">-- Pilih kegiatan --</option>
                        <?php while ($k = mysqli_fetch_assoc($data_kegiatan)) { ?>
                            <option value="<?php echo $k['id']; ?>">
                                <?php echo $k['nama_kegiatan']; ?> (<?php echo date("d-m-Y", strtotime($k['tanggal'])); ?>)
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Anggota</label>
                    <select name="id_anggota" class="form-select" required>
                        <option value="">-- Pilih anggota --</option>
                        <?php while ($a = mysqli_fetch_assoc($data_anggota)) { ?>
                            <option value="<?php echo $a['id']; ?>">
                                <?php echo $a['nama']; ?> (<?php echo $a['nim']; ?>)
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status Kehadiran</label>
                    <select name="status" class="form-select">
                        <option value="hadir">Hadir</option>
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                        <option value="alpa">Alpa</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control">
                </div>
            </div>

            <button type="submit" name="simpan" class="btn btn-success mt-3">Simpan</button>
        </form>
    </div>
</div>

<!-- Tabel daftar absensi -->
<div class="card shadow-sm">
    <div class="card-header">Daftar Absensi (Total: <?php echo $jumlah; ?>)</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Nama Anggota</th>
                        <th>NIM</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($query)) {
                        // warna badge sesuai status
                        if ($row['status'] == "hadir") {
                            $warna = "success";
                        } elseif ($row['status'] == "izin") {
                            $warna = "info";
                        } elseif ($row['status'] == "sakit") {
                            $warna = "warning";
                        } else {
                            $warna = "danger";
                        }
                    ?>
                        <tr>
                            <td><?php echo $no; ?></td>
                            <td><?php echo $row['nama_kegiatan']; ?></td>
                            <td><?php echo date("d-m-Y", strtotime($row['tanggal'])); ?></td>
                            <td><?php echo $row['nama']; ?></td>
                            <td><?php echo $row['nim']; ?></td>
                            <td><span class="badge bg-<?php echo $warna; ?>"><?php echo $row['status']; ?></span></td>
                            <td><?php echo $row['keterangan']; ?></td>
                        </tr>
                    <?php
                        $no++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

