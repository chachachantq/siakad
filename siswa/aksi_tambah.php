<?php
include '../koneksi.php';

$id_mengajar = mysqli_real_escape_string($db_link, $_POST['id_mengajar']);
$nip         = mysqli_real_escape_string($db_link, $_POST['nip']);
$id_kelas    = mysqli_real_escape_string($db_link, $_POST['id_kelas']);
$id_prodi    = mysqli_real_escape_string($db_link, $_POST['id_prodi']);

$query = "INSERT INTO mengajar (id_mengajar, nip, id_kelas, id_prodi) VALUES ('$id_mengajar', '$nip', '$id_kelas', '$id_prodi')";
$eksekusi = mysqli_query($db_link, $query);
if($eksekusi){
    header("Location: data.php?pesan=berhasil_tambah");
    exit;
} else {
    echo "Gagal menambahkan data : " . mysqli_error($db_link);
}
?>