<?php
include '../koneksi.php';

$id_prodi   = mysqli_real_escape_string($db_link, $_POST['id_prodi']);
$nama_prodi = mysqli_real_escape_string($db_link, $_POST['nama_prodi']);

$query = mysqli_query($db_link, "UPDATE prodi SET nama_prodi='$nama_prodi' WHERE id_prodi='$id_prodi'");

if($query) {
    header("Location: data.php?pesan=berhasil_update");
    exit;
} else {
    echo "Gagal update data: " . mysqli_error($db_link);
}
?>