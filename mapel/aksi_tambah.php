<?php
include '../koneksi.php';

$id_mapel = mysqli_real_escape_string($db_link, $_POST['id_mapel']);
$nama_mapel = mysqli_real_escape_string($db_link, $_POST['nama_mapel']);

$query = "INSERT INTO mapel (id_mapel, nama_mapel) VALUES ('$id_mapel', '$nama_mapel')";
$eksekusi = mysqli_query($db_link, $query);

if($eksekusi){
    header("Location: data.php?pesan=berhasil_tambah");
    exit;
} else {
    echo "Gagal menambahkan data : " . mysqli_error($db_link);
}
?>