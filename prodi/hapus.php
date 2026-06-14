<?php
include '../koneksi.php';

if (isset($_GET['id_prodi'])) {
    $id_prodi = mysqli_real_escape_string($db_link, $_GET['id_prodi']);

    $query = "DELETE FROM prodi WHERE id_prodi = '$id_prodi'";
    $eksekusi = mysqli_query($db_link, $query);

    if ($eksekusi) {
        header("Location: data.php?pesan=berhasil_hapus");
        exit;
    } else {
        echo "Gagal menghapus data: " . mysqli_error($db_link);
    }
} else {
    header("Location: data.php");
    exit;
}
?>