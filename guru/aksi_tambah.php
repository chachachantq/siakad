<?php
include '../koneksi.php';

$id_guru = mysqli_real_escape_string($db_link, $_POST['nip']);
$nama_guru = mysqli_real_escape_string($db_link, $_POST['nama_guru']);
$alamat_guru = mysqli_real_escape_string($db_link, $_POST['alamat_guru']);
$jk_guru = mysqli_real_escape_string($db_link, $_POST['jk_guru']);

$query = "INSERT INTO guru (nip, nama_guru, alamat_guru, jk_guru) VALUES ('$nip', '$nama_guru', '$alamat_guru', '$jk_guru')";
$eksekusi = mysqli_query($db_link, $query);

if($eksekusi){
    header("Location: data.php?pesan=berhasil_tambah");
    exit;
} else {
    echo "Gagal menambahkan data : " . mysqli_error($db_link);
}
?>