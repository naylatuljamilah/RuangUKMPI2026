<?php
include "koneksi.php";
$pesan_error   = "";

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

$query  = mysqli_query($conn, "SELECT * FROM anggota ORDER BY nama");
$jumlah = mysqli_num_rows($query);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h3 fw-bold mb-0">Data Anggota</h1>
    <a href="index.php?page=anggota_tambah" class="btn btn-success">+ Tambah Anggota</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIM</th>
                        <th>Prodi</th>
                        <th>Angkatan</th>
                        <th>Jabatan</th>
                        <th>No. HP</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($query)) {
                        // warna badge status
                        if ($row['status'] == "aktif") {
                            $warna = "success";
                        } else {
                            $warna = "secondary";
                        }
                    ?>
                        <tr>
                            <td><?php echo $no; ?></td>
                            <td><?php echo $row['nama']; ?></td>
                            <td><?php echo $row['nim']; ?></td>
                            <td><?php echo $row['prodi']; ?></td>
                            <td><?php echo $row['angkatan']; ?></td>
                            <td><?php echo $row['jabatan']; ?></td>
                            <td><?php echo $row['no_hp']; ?></td>
                            <td><span class="badge bg-<?php echo $warna; ?>"><?php echo $row['status']; ?></span></td>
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