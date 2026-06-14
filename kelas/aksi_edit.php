<?php
include '../koneksi.php';

$id_kelas   = mysqli_real_escape_string($db_link, $_POST['id_kelas']);
$nama_kelas = mysqli_real_escape_string($db_link, $_POST['nama_kelas']);

$query = mysqli_query($db_link, "UPDATE kelas SET nama_kelas='$nama_kelas' WHERE id_kelas='$id_kelas'");

if($query) {
    header("Location: data.php?pesan=berhasil_update");
    exit;
} else {
    echo "Gagal update data: " . mysqli_error($db_link);
}
?>