<?php
include '../koneksi.php';

$id_mengajar = mysqli_real_escape_string($db_link, $_POST['id_mengajar']);
$nip         = mysqli_real_escape_string($db_link, $_POST['nip']);
$id_kelas    = mysqli_real_escape_string($db_link, $_POST['id_kelas']);
$id_prodi    = mysqli_real_escape_string($db_link, $_POST['id_prodi']);

$query = "UPDATE mengajar SET nip='$nip', id_kelas='$id_kelas', id_prodi='$id_prodi' WHERE id_mengajar='$id_mengajar'";
$update = mysqli_query($db_link, $query);

if ($update) {
    header("Location: data.php?pesan=berhasil_update");
    exit;
} else {
    echo "Gagal mengupdate data: " . mysqli_error($db_link);
}
?>