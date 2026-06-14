<?php
include '../koneksi.php';
$id_prodi   = mysqli_real_escape_string($db_link, $_POST['id_prodi']);
$nama_prodi = mysqli_real_escape_string($db_link, $_POST['nama_prodi']);


$query = "INSERT INTO prodi (id_prodi, nama_prodi) VALUES ('$id_prodi', '$nama_prodi')";
$eksekusi = mysqli_query($db_link, $query);

if($eksekusi){
    header("Location: data.php?pesan=berhasil_tambah");
    exit;
} else {
    echo "Gagal menambahkan data: " . mysqli_error($db_link);
}
?>