<?php
include '../koneksi.php';

$nis      = mysqli_real_escape_string($db_link, $_POST['nis']);
$nip      = mysqli_real_escape_string($db_link, $_POST['nip']);
$id_kelas = mysqli_real_escape_string($db_link, $_POST['id_kelas']);
$id_prodi = mysqli_real_escape_string($db_link, $_POST['id_prodi']);
$id_mapel = mysqli_real_escape_string($db_link, $_POST['id_mapel']);

// Mengubah input string menjadi float agar mendukung angka desimal/koma
$uh       = floatval($_POST['uh']);
$uts      = floatval($_POST['uts']);
$uas      = floatval($_POST['uas']);

// Otomatis mengambil 'nama_guru' berdasarkan NIP yang dipilih
$ambil_guru = mysqli_query($db_link, "SELECT nama_guru FROM guru WHERE nip='$nip'");
$dg = mysqli_fetch_assoc($ambil_guru);
$nama_guru = $dg['nama_guru'];

// RUMUS LOGIKA: Ditambah dulu baru dibagi 3
$na = ($uh + $uts + $uas) / 3;
$na = round($na, 2);

$query = "INSERT INTO nilai (nip, nama_guru, id_kelas, id_prodi, id_mapel, nis, UH, UTS, UAS, NA) 
          VALUES ('$nip', '$nama_guru', '$id_kelas', '$id_prodi', '$id_mapel', '$nis', '$uh', '$uts', '$uas', '$na')";

if (mysqli_query($db_link, $query)) {
    header("Location: data.php?pesan=berhasil_tambah");
    exit;
} else {
    echo "Gagal menyimpan data nilai: " . mysqli_error($db_link);
}
?>