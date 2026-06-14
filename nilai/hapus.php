<?php
include '../koneksi.php';

if (isset($_GET['id_nilai'])) {
    $id_nilai = mysqli_real_escape_string($db_link, $_GET['id_nilai']);

    $query = "DELETE FROM nilai WHERE id_nilai = '$id_nilai'";
    
    if (mysqli_query($db_link, $query)) {
        header("Location: data.php?pesan=berhasil_hapus");
        exit;
    } else {
        echo "Gagal menghapus data nilai: " . mysqli_error($db_link);
    }
} else {
    header("Location: data.php");
    exit;
}
?>