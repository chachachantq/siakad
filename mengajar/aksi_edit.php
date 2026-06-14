<?php
include '../koneksi.php';

$nip          = mysqli_real_escape_string($db_link, $_POST['nip']);
$id_kelas    = mysqli_real_escape_string($db_link, $_POST['id_kelas']);
$id_prodi    = mysqli_real_escape_string($db_link, $_POST['id_prodi']);
$nama_mapel    = mysqli_real_escape_string($db_link, $_POST['nama_mapel']);

$query = "UPDATE mengajar SET id_kelas='$id_kelas', id_prodi='$id_prodi', nama_mapel='$nama_mapel' WHERE nip='$nip'";
$update = mysqli_query($db_link, $query);

if ($update) {
    header("Location: data.php?pesan=berhasil_update");
} else {
    echo "Gagal mengupdate data: " . mysqli_error($db_link);
}
?>