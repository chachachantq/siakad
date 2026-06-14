<?php
include '../koneksi.php';

$nip          = $_POST['nip'];
$nama_guru   = $_POST['nama_guru'];
$alamat_guru = $_POST['alamat_guru'];
$jk_guru     = $_POST['jk_guru'];

$query = "UPDATE guru SET nama_guru='$nama_guru', alamat_guru='$alamat_guru', jk_guru='$jk_guru' WHERE nip='$nip'";
$update = mysqli_query($db_link, $query);

if ($update) {
    header("Location: data.php?pesan=berhasil_update");
} else {
    echo "Gagal mengupdate data: " . mysqli_error($db_link);
}
?>