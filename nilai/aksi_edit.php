<?php
include '../koneksi.php';

$id_nilai = $_POST['id_nilai'];
$nip      = mysqli_real_escape_string($db_link, $_POST['nip']);
$id_kelas = mysqli_real_escape_string($db_link, $_POST['id_kelas']);
$id_prodi = mysqli_real_escape_string($db_link, $_POST['id_prodi']);
$id_mapel = mysqli_real_escape_string($db_link, $_POST['id_mapel']);

$uh       = floatval($_POST['uh']);
$uts      = floatval($_POST['uts']);
$uas      = floatval($_POST['uas']);

// Menarik data nama guru baru jika pengajar diganti
$ambil_guru = mysqli_query($db_link, "SELECT nama_guru FROM guru WHERE nip='$nip'");
$dg = mysqli_fetch_assoc($ambil_guru);
$nama_guru = $dg['nama_guru'];

// RUMUS HITUNG ULANG NA: Ditambah dulu baru dibagi 3
$na = ($uh + $uts + $uas) / 3;
$na = round($na, 2);

$query = "UPDATE nilai SET 
          nip='$nip', nama_guru='$nama_guru', id_kelas='$id_kelas', id_prodi='$id_prodi', id_mapel='$id_mapel', 
          UH='$uh', UTS='$uts', UAS='$uas', NA='$na' 
          WHERE id_nilai='$id_nilai'";

if (mysqli_query($db_link, $query)) {
    header("Location: data.php?pesan=berhasil_update");
    exit;
} else {
    echo "Gagal memperbarui data nilai: " . mysqli_error($db_link);
}
?>