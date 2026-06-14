<?php
include '../koneksi.php';

if (isset($_GET['nip'])) {
    $nip = mysqli_real_escape_string($db_link, $_GET['nip']);
    $query = "DELETE FROM guru WHERE nip = '$nip'";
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