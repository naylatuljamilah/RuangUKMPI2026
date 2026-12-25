<?php
include "koneksi.php";
$query  = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY tanggal DESC");
$jumlah = mysqli_num_rows($query);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h3 fw-bold mb-0">Data Kegiatan</h1>
    <a href="index.php?page=kegiatan_tambah" class="btn btn-success">+ Tambah Kegiatan</a>
</div>

<?php if (isset($_GET['status']) && $_GET['status'] == "sukses") { ?>
    <div class="alert alert-success">Data berhasil disimpan!</div>
<?php } ?>

<div class="card shadow-sm">
    <div class="card-header">Daftar Kegiatan (Total: <?php echo $jumlah; ?>)</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Tempat</th>
                        <th>Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($query)) {
                    ?>
                        <tr>
                            <td><?php echo $no; ?></td>
                            <td><?php echo $row['nama_kegiatan']; ?></td>
                            <td><?php echo date("d-m-Y", strtotime($row['tanggal'])); ?></td>
                            <td><?php echo substr($row['waktu'], 0, 5); ?></td>
                            <td><?php echo $row['tempat']; ?></td>
                            <td><?php echo $row['deskripsi']; ?></td>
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