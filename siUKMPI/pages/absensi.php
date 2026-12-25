<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $id_kegiatan = $_POST['id_kegiatan'];
    $id_anggota  = $_POST['id_anggota'];
    $status      = $_POST['status'];
    $keterangan  = $_POST['keterangan'];
} ?>
