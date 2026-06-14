<?php

$folder = basename(dirname($_SERVER['PHP_SELF']));
$file   = basename($_SERVER['PHP_SELF']);

if ($file == 'index.php') {
    $musik = '/phpmarsha/web/kita_kesana.mp3';
}
else {
    switch ($folder) {

        case 'siswa':
            $musik = '/phpmarsha/web/tujuh_belas.mp3';
            break;

        case 'guru':
            $musik = '/phpmarsha/web/manusia_kuat.mp3';
            break;

        case 'kelas':
            $musik = '/phpmarsha/web/monolog.mp3';
            break;

        case 'mapel':
            $musik = '/phpmarsha/web/laskar_pelangi.mp3';
            break;

        case 'prodi':
            $musik = '/phpmarsha/web/kangen.mp3';
            break;

        case 'nilai':
            $musik = '/phpmarsha/web/sempurna.mp3';
            break;

        case 'mengajar':
            $musik = '/phpmarsha/web/ini_abadi.mp3';
            break;

        default:
            $musik = '/phpmarsha/web/kita_kesana.mp3';
            break;
    }
}
?>

<audio id="bgmAudio" autoplay loop hidden>
    <source src="<?= $musik ?>" type="audio/mpeg">
</audio>

<script>
document.addEventListener('click', function() {
    const audio = document.getElementById('bgmAudio');

    if (audio.paused) {
        audio.play().catch(function(err) {
            console.log(err);
        });
    }
}, { once: true });
</script>