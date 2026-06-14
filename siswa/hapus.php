<?php
include '../koneksi.php';

if (isset($_GET['nis'])) {
    $nis = mysqli_real_escape_string($db_link, $_GET['nis']);
    $query = "DELETE FROM siswa WHERE nis = '$nis'";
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
<?php include '../musik.php'; ?>