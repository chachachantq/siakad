<?php
include '../koneksi.php';

$id_mapel          = $_POST['id_mapel'];
$nama_mapel   = $_POST['nama_mapel'];

$query = "UPDATE mapel SET nama_mapel='$nama_mapel' WHERE id_mapel='$id_mapel'";
$update = mysqli_query($db_link, $query);

if ($update) {
    header("Location: data.php?pesan=berhasil_update");
} else {
    echo "Gagal mengupdate data: " . mysqli_error($db_link);
}
?>