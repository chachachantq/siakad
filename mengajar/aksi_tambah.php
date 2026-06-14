<?php

include '../koneksi.php';

$nip = mysqli_real_escape_string($db_link, $_POST['nip']);

$id_kelas = mysqli_real_escape_string($db_link, $_POST['id_kelas']);

$id_prodi = mysqli_real_escape_string($db_link, $_POST['id_prodi']);

$nama_mapel = mysqli_real_escape_string($db_link, $_POST['nama_mapel']);
$query = "INSERT INTO mengajar
(nip, id_kelas, id_prodi, nama_mapel)

VALUES

('$nip', '$id_kelas', '$id_prodi', '$nama_mapel')";

$eksekusi = mysqli_query($db_link, $query);

if($eksekusi){

    header("Location: data.php?pesan=berhasil_tambah");
    exit;

}else{

    echo "Gagal menambahkan data : " . mysqli_error($db_link);

}

?>