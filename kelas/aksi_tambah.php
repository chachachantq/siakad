<?php
include '../koneksi.php';
$id_prodi   = mysqli_real_escape_string($db_link, $_POST['id_kelas']);
$nama_prodi = mysqli_real_escape_string($db_link, $_POST['nama_kelas']);


$query = "INSERT INTO kelas (id_kelas, nama_kelas) VALUES ('$id_prodi', '$nama_prodi')";
$eksekusi = mysqli_query($db_link, $query);

if($eksekusi){
    header("Location: data.php?pesan=berhasil_tambah");
    exit;
} else {
    echo "Gagal menambahkan data: " . mysqli_error($db_link);
}
?>